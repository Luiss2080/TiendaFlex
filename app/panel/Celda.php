<?php

/** Dibuja el contenido de una celda de la tabla o un dato del modal según su tipo. Devuelve HTML seguro. */
class Celda
{
    public static function render($tipo, $valor, array $fila = [], array $col = [])
    {
        if (strpos($tipo, 'estado:') === 0) {
            return $valor === null || $valor === '' ? self::vacio() : pastilla(substr($tipo, 7), $valor);
        }
        switch ($tipo) {
            case 'dinero':
                return $valor === null || $valor === '' ? self::vacio() : dinero($valor, 'font-extrabold text-ciruela-900');
            case 'fecha':
                return e(fecha_corta($valor));
            case 'fechahora':
                return '<span class="whitespace-nowrap">' . e(fecha_hora($valor)) . '</span>';
            case 'persona':
                return self::persona($valor, $fila[$col['sub'] ?? ''] ?? '');
            case 'producto':
                $img = $fila['image'] ?? '';
                return '<span class="inline-flex w-44 max-w-full items-center gap-2.5 text-left">' . ($img ? '<img src="' . e(View::asset($img)) . '" alt="" class="size-11 shrink-0 rounded-xl bg-violeta-50 object-cover">' : '')
                    . '<span class="leading-tight"><strong class="block text-ciruela-900">' . e($valor) . '</strong><span class="text-xs text-slate-500">' . e($fila['sku'] ?? '') . '</span></span></span>';
            case 'stock':
                $n = (int)$valor;
                $c = $n < 1 ? 'bg-rose-100 text-rose-800' : ($n <= 10 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800');
                return '<span class="inline-flex min-w-10 justify-center rounded-full px-2.5 py-1 text-xs font-extrabold ' . $c . '">' . $n . '</span>';
            case 'bool':
                return pastilla('activo', (int)(bool)$valor);
            case 'estrellas':
                $nota = $valor;
                ob_start();
                include dirname(__DIR__) . '/views/partials/estrellas.php';
                return ob_get_clean();
            case 'codigo':
                return '<code class="whitespace-nowrap rounded-lg bg-violeta-50 px-2 py-1 text-xs font-bold text-violeta-800">' . e($valor) . '</code>';
            case 'largo':
                return '<span class="line-clamp-2 max-w-xs text-left text-slate-700">' . e($valor) . '</span>';
            case 'numero':
                return '<span class="font-bold">' . e($valor) . '</span>';
            case 'tel':
                return $valor ? '<span class="whitespace-nowrap">' . e($valor) . '</span>' : self::vacio();
            default:
                return $valor === null || $valor === '' ? self::vacio() : e($valor);
        }
    }

    public static function vacio()
    {
        return '<span class="text-slate-400">Sin dato</span>';
    }

    /** Avatar de iniciales de ancho fijo (queda en la misma vertical en toda la columna). */
    public static function avatar($nombre, $tam = 'size-10')
    {
        $cols = ['bg-violeta-600', 'bg-naranja-500', 'bg-turquesa-600'];
        return '<span class="inline-flex ' . $tam . ' shrink-0 items-center justify-center rounded-full ' . $cols[crc32((string)$nombre) % 3] . ' text-xs font-extrabold text-white">' . e(iniciales(str_replace(' (ejemplo)', '', $nombre))) . '</span>';
    }

    public static function persona($nombre, $sub = '')
    {
        $cols = ['bg-violeta-600', 'bg-naranja-500', 'bg-turquesa-600'];
        $c = $cols[crc32((string)$nombre) % 3];
        return '<span class="inline-flex w-52 max-w-full items-center gap-2.5 text-left"><span class="inline-flex size-10 shrink-0 items-center justify-center rounded-full ' . $c . ' text-xs font-extrabold text-white">'
            . e(iniciales(str_replace(' (ejemplo)', '', $nombre))) . '</span><span class="leading-tight"><strong class="block text-ciruela-900">' . e($nombre) . '</strong>'
            . ($sub !== '' ? '<span class="text-xs text-slate-500">' . e($sub) . '</span>' : '') . '</span></span>';
    }
}
