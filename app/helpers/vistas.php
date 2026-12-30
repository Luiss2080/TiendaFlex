<?php

/**
 * Ayudantes de presentación: iconos, dinero, fechas, etiquetas y enlaces.
 */

if (!function_exists('e')) {
    function e($valor)
    {
        return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('icono')) {
    /** Icono vectorial en línea (Lucide) o logotipo real de red social (Simple Icons). */
    function icono($nombre, $clases = 'size-5', $titulo = null)
    {
        static $mapa = null;
        if ($mapa === null) {
            $mapa = require dirname(__DIR__, 2) . '/resources/iconos.php';
        }
        if (!isset($mapa[$nombre])) {
            $nombre = 'tag';
        }
        list($tipo, $dibujo) = $mapa[$nombre];
        $aria = $titulo ? 'role="img" aria-label="' . e($titulo) . '"' : 'aria-hidden="true"';
        if ($tipo === 'm') {
            return '<svg class="' . e($clases) . '" viewBox="0 0 24 24" fill="currentColor" ' . $aria . '>' . $dibujo . '</svg>';
        }
        return '<svg class="' . e($clases) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" '
            . 'stroke-linecap="round" stroke-linejoin="round" ' . $aria . '>' . $dibujo . '</svg>';
    }
}

if (!function_exists('dinero_txt')) {
    /** Texto plano: «Bs 1.234,50» con espacio duro para que no se parta. */
    function dinero_txt($monto)
    {
        return 'Bs' . "\u{00A0}" . number_format((float)$monto, 2, ',', '.');
    }
}

if (!function_exists('dinero')) {
    function dinero($monto, $clases = '')
    {
        return '<span class="whitespace-nowrap ' . e($clases) . '">' . e(dinero_txt($monto)) . '</span>';
    }
}

if (!function_exists('fecha_corta')) {
    function fecha_corta($fecha)
    {
        return $fecha ? date('d/m/Y', strtotime($fecha)) : 'Sin fecha';
    }
}

if (!function_exists('fecha_hora')) {
    function fecha_hora($fecha)
    {
        return $fecha ? date('d/m/Y H:i', strtotime($fecha)) : 'Sin registro';
    }
}

if (!function_exists('iniciales')) {
    function iniciales($nombre)
    {
        $partes = preg_split('/\s+/u', trim((string)$nombre));
        $a = mb_substr($partes[0] ?? '', 0, 1);
        $b = count($partes) > 1 ? mb_substr($partes[count($partes) - 1], 0, 1) : '';
        return mb_strtoupper($a . $b);
    }
}

if (!function_exists('estados')) {
    /** Catálogo de estados: [etiqueta, clases de la pastilla, icono]. */
    function estados($tipo)
    {
        $m = [
            'pedido' => [
                'pendiente' => ['Pendiente', 'bg-amber-100 text-amber-800 ring-amber-300', 'hourglass'],
                'preparando' => ['Preparando', 'bg-violet-100 text-violet-800 ring-violet-300', 'package'],
                'en_camino' => ['En camino', 'bg-sky-100 text-sky-800 ring-sky-300', 'truck'],
                'entregado' => ['Entregado', 'bg-emerald-100 text-emerald-800 ring-emerald-300', 'package-check'],
                'cancelado' => ['Cancelado', 'bg-rose-100 text-rose-800 ring-rose-300', 'x'],
            ],
            'pago' => [
                'pendiente' => ['Pendiente', 'bg-amber-100 text-amber-800 ring-amber-300', 'hourglass'],
                'pagado' => ['Pagado', 'bg-emerald-100 text-emerald-800 ring-emerald-300', 'badge-check'],
                'completado' => ['Completado', 'bg-emerald-100 text-emerald-800 ring-emerald-300', 'badge-check'],
                'fallido' => ['Fallido', 'bg-rose-100 text-rose-800 ring-rose-300', 'circle-alert'],
                'reembolsado' => ['Reembolsado', 'bg-slate-100 text-slate-700 ring-slate-300', 'undo-2'],
            ],
            'metodo' => [
                'qr_simulado' => ['QR simulado', 'bg-violet-100 text-violet-800 ring-violet-300', 'qr-code'],
                'tarjeta_simulada' => ['Tarjeta simulada', 'bg-sky-100 text-sky-800 ring-sky-300', 'credit-card'],
                'contra_entrega' => ['Contra entrega', 'bg-orange-100 text-orange-800 ring-orange-300', 'banknote'],
            ],
            'rol' => [
                'admin' => ['Administrador', 'bg-violet-100 text-violet-800 ring-violet-300', 'key-round'],
                'ventas' => ['Ventas', 'bg-orange-100 text-orange-800 ring-orange-300', 'receipt'],
                'almacen' => ['Almacén', 'bg-teal-100 text-teal-800 ring-teal-300', 'boxes'],
                'cliente' => ['Cliente', 'bg-slate-100 text-slate-700 ring-slate-300', 'user'],
            ],
            'mensaje' => [
                'nuevo' => ['Nuevo', 'bg-orange-100 text-orange-800 ring-orange-300', 'mail'],
                'leido' => ['Leído', 'bg-sky-100 text-sky-800 ring-sky-300', 'eye'],
                'respondido' => ['Respondido', 'bg-emerald-100 text-emerald-800 ring-emerald-300', 'check-circle'],
            ],
            'activo' => [
                '1' => ['Activo', 'bg-emerald-100 text-emerald-800 ring-emerald-300', 'check-circle'],
                '0' => ['Inactivo', 'bg-slate-100 text-slate-600 ring-slate-300', 'x'],
            ],
            'resena' => [
                '1' => ['Aprobada', 'bg-emerald-100 text-emerald-800 ring-emerald-300', 'check-circle'],
                '0' => ['En revisión', 'bg-amber-100 text-amber-800 ring-amber-300', 'hourglass'],
            ],
        ];
        return $m[$tipo] ?? [];
    }
}

if (!function_exists('pastilla')) {
    function pastilla($tipo, $valor)
    {
        $d = estados($tipo)[(string)$valor] ?? [ucfirst(str_replace('_', ' ', (string)$valor)), 'bg-slate-100 text-slate-700 ring-slate-300', 'tag'];
        return '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold ring-1 ' . $d[1] . '">'
            . icono($d[2], 'size-3.5') . e($d[0]) . '</span>';
    }
}

if (!function_exists('whatsapp_url')) {
    function whatsapp_url($texto = '')
    {
        $numero = preg_replace('/\D/', '', $_ENV['WHATSAPP_NUMBER'] ?? '59170000001');
        return 'https://wa.me/' . $numero . ($texto !== '' ? '?text=' . rawurlencode($texto) : '');
    }
}

if (!function_exists('es_local')) {
    function es_local()
    {
        return ($_ENV['APP_ENV'] ?? '') === 'local';
    }
}

if (!function_exists('numero_pedido')) {
    function numero_pedido($id, $anio = null)
    {
        return sprintf('TF-%s-%05d', $anio ?: date('Y'), $id);
    }
}

if (!function_exists('atencion_estado')) {
    /** ¿Estamos atendiendo ahora? Lunes a sábado de 9:00 a 19:00 (hora de Bolivia). */
    function atencion_estado($ahora = null)
    {
        $ahora = $ahora ?: new DateTimeImmutable('now');
        $dia = (int)$ahora->format('N');
        $h = (int)$ahora->format('G') + (int)$ahora->format('i') / 60;
        $abierto = $dia !== 7 && $h >= 9 && $h < 19;
        return ['abierto' => $abierto, 'texto' => $abierto ? 'Atendiendo ahora · cerramos a las 19:00' : ($dia === 6 && $h >= 19 || $dia === 7 ? 'Cerrado ahora · abrimos el lunes a las 9:00' : 'Cerrado ahora · abrimos a las 9:00')];
    }
}
