<?php

/**
 * «Flex Hora»: la ventana de entrega prometida según la zona y la hora actual.
 * Atendemos de lunes a sábado de 09:00 a 19:00; el domingo no hay despachos.
 */
class FlexService
{
    const APERTURA = 9;
    const CIERRE = 19;
    const MARGEN_MIN = 30;

    public static function ventana(DateTimeInterface $ahora, $etaMin)
    {
        $inicio = DateTimeImmutable::createFromInterface($ahora);
        $llegada = $inicio->modify('+' . (int)$etaMin . ' minutes');
        $dia = (int)$llegada->format('N'); // 7 = domingo
        $cierreHoy = $inicio->setTime(self::CIERRE, 0);
        $abre = (int)$inicio->format('G') >= self::APERTURA;
        $mismoDia = $dia !== 7 && $abre && $llegada->modify('+' . self::MARGEN_MIN . ' minutes') <= $cierreHoy
            && $llegada->format('Y-m-d') === $inicio->format('Y-m-d');

        if ($mismoDia) {
            $desde = $llegada;
            $hoy = true;
        } else {
            $siguiente = $inicio;
            if ($inicio->format('N') === '7' || (int)$inicio->format('G') >= self::CIERRE - 1 || $llegada->format('Y-m-d') !== $inicio->format('Y-m-d')) {
                $siguiente = $inicio->modify('+1 day');
            }
            if ((int)$siguiente->format('N') === 7) {
                $siguiente = $siguiente->modify('+1 day');
            }
            $desde = $siguiente->setTime(self::APERTURA, 0)->modify('+' . max(60, (int)$etaMin) . ' minutes');
            $hoy = $siguiente->format('Y-m-d') === $inicio->format('Y-m-d');
        }
        $hasta = $desde->modify('+' . self::MARGEN_MIN . ' minutes');
        $dias = ['', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo'];
        $cuando = $hoy ? 'Hoy' : ($desde->format('Y-m-d') === $inicio->modify('+1 day')->format('Y-m-d') ? 'Mañana' : ucfirst($dias[(int)$desde->format('N')]));

        return [
            'hoy' => $hoy,
            'desde' => $desde->format('H:i'),
            'hasta' => $hasta->format('H:i'),
            'etiqueta' => $cuando . ', entre ' . $desde->format('H:i') . ' y ' . $hasta->format('H:i'),
        ];
    }
}
