<?php

/**
 * Cerebro de «Flexi», la mascota de TiendaFlex. Reglas simples por palabras
 * clave que responden con datos reales (zonas, precios, ofertas) de la base.
 * Devuelve: texto, opciones (botones de respuesta rápida), productos y enlaces.
 */
class ChatService
{
    private $productos;
    private $zonas;

    public function __construct($productos = null, $zonas = null)
    {
        $this->productos = $productos ?: new Product();
        $this->zonas = $zonas ?: new ShippingZone();
    }

    /** Preguntas frecuentes del chat: id, etiqueta, descripción corta e icono (las pinta el widget y las usan las respuestas rápidas). */
    public static function menu()
    {
        return [
            ['id' => 'envio', 'etiqueta' => 'Costos y tiempos de envío', 'detalle' => 'Por anillo y hora de entrega', 'icono' => 'truck'],
            ['id' => 'pago', 'etiqueta' => 'Cómo pagar', 'detalle' => 'QR, tarjeta o contra entrega (simulados)', 'icono' => 'credit-card'],
            ['id' => 'ofertas', 'etiqueta' => 'Ofertas de hoy', 'detalle' => 'Lo que está rebajado ahora mismo', 'icono' => 'percent'],
            ['id' => 'regalo', 'etiqueta' => 'Regalo según mi presupuesto', 'detalle' => 'Solo lo que sí hay en stock', 'icono' => 'gift'],
            ['id' => 'seguimiento', 'etiqueta' => 'Seguir mi pedido', 'detalle' => 'Con tu número y tu teléfono', 'icono' => 'route'],
            ['id' => 'devolucion', 'etiqueta' => 'Cambios y garantía', 'detalle' => '7 días con tu número de pedido', 'icono' => 'rotate-ccw'],
            ['id' => 'horario', 'etiqueta' => 'Horario de atención', 'detalle' => 'Lunes a sábado, 9:00 a 19:00', 'icono' => 'clock'],
            ['id' => 'asesor', 'etiqueta' => 'Hablar con una persona', 'detalle' => 'Te pasamos al equipo por WhatsApp', 'icono' => 'whatsapp'],
        ];
    }

    public static function normalizar($t)
    {
        $t = mb_strtolower(trim((string)$t));
        return strtr($t, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n']);
    }

    public function intencion($texto)
    {
        $t = self::normalizar($texto);
        $mapa = [
            'saludo' => ['hola', 'buenas', 'buen dia', 'buenos dias', 'buenas tardes', 'hey'],
            'envio' => ['envio', 'delivery', 'entrega', 'zona', 'anillo', 'cuanto tarda', 'llega', 'despacho', 'costo de envio'],
            'pago' => ['pago', 'pagar', 'qr', 'tarjeta', 'contra entrega', 'efectivo', 'factura'],
            'ofertas' => ['oferta', 'descuento', 'promo', 'rebaja', 'barato'],
            'regalo' => ['regalo', 'presupuesto', 'sugerencia', 'recomienda', 'recomendame'],
            'seguimiento' => ['seguimiento', 'mi pedido', 'donde esta', 'rastrear', 'estado del pedido'],
            'horario' => ['horario', 'hora', 'abren', 'atienden', 'domingo'],
            'devolucion' => ['devolucion', 'cambio', 'garantia', 'reembolso', 'devolver'],
            'asesor' => ['asesor', 'persona', 'humano', 'whatsapp', 'hablar', 'llamar', 'telefono'],
        ];
        foreach ($mapa as $int => $palabras) {
            foreach ($palabras as $p) {
                if (preg_match('/\b' . preg_quote($p, '/') . '/u', $t)) {
                    return $int;
                }
            }
        }
        return preg_match('/\d{2,}/', $t) ? 'regalo' : 'buscar';
    }

    public function responder($texto, $ahora = null)
    {
        $ahora = $ahora ?: new DateTimeImmutable('now');
        $texto = mb_substr(trim((string)$texto), 0, 200);
        $int = $this->intencion($texto);
        $m = 'responder' . ucfirst($int);
        return $this->$m($texto, $ahora);
    }

    private function base($texto, array $extra = [])
    {
        return array_merge(['texto' => $texto, 'opciones' => [], 'productos' => [], 'enlace' => null], $extra);
    }

    private function responderSaludo($t, $ahora)
    {
        $h = (int)$ahora->format('G');
        $s = $h < 12 ? '¡Buen día!' : ($h < 19 ? '¡Buenas tardes!' : '¡Buenas noches!');
        return $this->base("$s Soy Flexi, el resorte más veloz de Santa Cruz. ¿En qué te ayudo?", ['opciones' => self::menu()]);
    }

    private function responderEnvio($t, $ahora)
    {
        $lineas = [];
        foreach ($this->zonas->active() as $z) {
            $v = FlexService::ventana($ahora, $z['eta_minutes']);
            $lineas[] = $z['name'] . ': ' . dinero_txt($z['price']) . ' · ' . $v['etiqueta'];
        }
        $texto = "Entregamos en la mancha urbana, de lunes a sábado de 9:00 a 19:00. Estas ventanas son estimadas (tienda de ejemplo; no hay reparto real). Si pides ahora:\n• " . implode("\n• ", array_slice($lineas, 0, 5));
        $texto .= "\nDesde " . dinero_txt(BeneficiosService::META_ENVIO) . ' el envío es gratis.';
        return $this->base($texto, ['enlace' => ['etiqueta' => 'Calcular mi envío', 'url' => View::url('/#flex-hora')],
            'opciones' => [['id' => 'pago', 'etiqueta' => 'Cómo pagar'], ['id' => 'ofertas', 'etiqueta' => 'Ofertas de hoy']]]);
    }

    private function responderPago($t, $ahora)
    {
        return $this->base("Puedes pagar con QR, con tarjeta o contra entrega. Ojo: en esta tienda de ejemplo los pagos son simulados, no se cobra dinero real.",
            ['opciones' => [['id' => 'envio', 'etiqueta' => 'Costos de envío'], ['id' => 'seguimiento', 'etiqueta' => 'Seguir mi pedido']]]);
    }

    private function responderOfertas($t, $ahora)
    {
        $of = $this->productos->offers(3);
        return $this->base(($of ? 'Estas son las mejores ofertas ahora mismo.' : 'Hoy no hay ofertas activas, pero mira lo nuevo.') . ' Además, con el Combo Resorte ahorras 5% comprando de 3 estantes y 10% de 4:',
            ['productos' => $this->resumenProductos($of), 'enlace' => ['etiqueta' => 'Ver todas las ofertas', 'url' => View::url('/tienda?oferta=1')]]);
    }

    private function responderRegalo($t, $ahora)
    {
        if (preg_match('/(\d{2,5})/', $t, $m)) {
            $max = (int)$m[1];
            $p = $this->productos->withinBudget($max, 3);
            if ($p) {
                return $this->base('Con ' . dinero_txt($max) . ' te recomiendo:', ['productos' => $this->resumenProductos($p)]);
            }
            return $this->base('Con ese monto no tengo productos disponibles todavía. ¿Probamos con un presupuesto mayor?');
        }
        return $this->base('Dime cuánto quieres gastar, por ejemplo «150 Bs», y te sugiero opciones que sí hay en stock.',
            ['opciones' => [['id' => 'r100', 'etiqueta' => 'Hasta 100 Bs'], ['id' => 'r250', 'etiqueta' => 'Hasta 250 Bs'], ['id' => 'r500', 'etiqueta' => 'Hasta 500 Bs']]]);
    }

    private function responderSeguimiento($t, $ahora)
    {
        return $this->base('Con tu número de pedido (por ejemplo TF-2026-00012) y tu teléfono puedes ver en qué paso va.',
            ['enlace' => ['etiqueta' => 'Seguir mi pedido', 'url' => View::url('/seguimiento')]]);
    }

    private function responderHorario($t, $ahora)
    {
        return $this->base('Atendemos y despachamos de lunes a sábado, de 9:00 a 19:00. Los domingos no hay despachos: tu pedido sale el lunes.');
    }

    private function responderDevolucion($t, $ahora)
    {
        return $this->base('Puedes cambiar un producto sin uso dentro de 7 días con tu número de pedido. Si llegó dañado, escríbenos con una foto y lo reponemos.',
            ['enlace' => ['etiqueta' => 'Ir a contacto', 'url' => View::url('/contacto')]]);
    }

    private function responderAsesor($t, $ahora)
    {
        return $this->base('Una persona del equipo te atiende por WhatsApp. Cuéntale qué necesitas.',
            ['enlace' => ['etiqueta' => 'Abrir WhatsApp', 'url' => whatsapp_url('Hola TiendaFlex, necesito ayuda con mi compra.'), 'externo' => true]]);
    }

    private function responderBuscar($t, $ahora)
    {
        $r = $t !== '' ? $this->productos->filter(['q' => $t, 'stock' => 1], 1, 3) : ['data' => []];
        if ($r['data']) {
            return $this->base('Esto encontré para «' . $t . '»:', ['productos' => $this->resumenProductos($r['data'])]);
        }
        return $this->base('No encontré eso, pero puedo ayudarte con estos temas o pasarte con una persona.', ['opciones' => self::menu()]);
    }

    private function resumenProductos(array $filas)
    {
        return array_map(function ($p) {
            return ['nombre' => $p['name'], 'precio' => dinero_txt($p['final_price']), 'imagen' => View::asset($p['image']),
                'url' => View::url('/producto/' . $p['slug'])];
        }, $filas);
    }
}
