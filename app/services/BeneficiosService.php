<?php

/**
 * Dos beneficios de la tienda, calculados SIEMPRE en el servidor:
 * - «Combo Resorte»: comprar de varios estantes descuenta del subtotal.
 * - «Envío Flex gratis»: a partir de cierto monto (ya con descuento) no se cobra el envío.
 */
class BeneficiosService
{
    const META_ENVIO = 500;
    const NIVELES = [4 => 10, 3 => 5]; // categorías distintas => % de descuento

    public static function calcular(array $lineas, $envioZona = 0)
    {
        $subtotal = 0;
        $categorias = [];
        foreach ($lineas as $l) {
            $subtotal += $l['product']['final_price'] * $l['quantity'];
            $categorias[$l['product']['category_id']] = true;
        }
        $n = count($categorias);
        $pct = 0;
        foreach (self::NIVELES as $minimo => $valor) {
            if ($n >= $minimo) {
                $pct = $valor;
                break;
            }
        }
        $descuento = round($subtotal * $pct / 100, 2);
        $neto = round($subtotal - $descuento, 2);
        $gratis = $subtotal > 0 && $neto >= self::META_ENVIO;
        $envio = $gratis ? 0.0 : (float)$envioZona;

        return [
            'subtotal' => $subtotal,
            'categorias' => $n,
            'porcentaje' => $pct,
            'descuento' => $descuento,
            'envio' => $envio,
            'envio_gratis' => $gratis,
            'falta_envio' => max(0, round(self::META_ENVIO - $neto, 2)),
            'avance_envio' => (int)min(100, floor($neto * 100 / self::META_ENVIO)),
            'total' => round($neto + $envio, 2),
        ];
    }
}
