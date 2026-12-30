<?php

/** Registro de módulos y grupos del menú lateral. */
class Panel
{
    const GRUPOS = [
        'ventas' => ['Ventas', 'Pedidos, cobros y clientes', 'receipt', ['pedidos', 'pagos', 'clientes', 'resenas']],
        'catalogo' => ['Catálogo', 'Productos, marcas y zonas', 'boxes', ['productos', 'categorias', 'marcas', 'zonas']],
        'comunicacion' => ['Comunicación', 'Mensajes de contacto', 'inbox', ['mensajes']],
        'sistema' => ['Sistema', 'Personal con acceso', 'settings', ['usuarios']],
    ];

    private static $cache = [];

    public static function modulo($slug)
    {
        if (!preg_match('/^[a-z]+$/', (string)$slug) || !is_file(__DIR__ . "/modulos/$slug.php")) {
            return null;
        }
        return self::$cache[$slug] ??= new Modulo(require __DIR__ . "/modulos/$slug.php");
    }

    /** Menú visible para un rol: grupos con sus módulos y contadores. */
    public static function menu($rol)
    {
        $out = [];
        foreach (self::GRUPOS as $k => $g) {
            $items = [];
            foreach ($g[3] as $slug) {
                if (Auth::puede($slug, $rol) && ($m = self::modulo($slug))) {
                    $items[] = ['slug' => $slug, 'etiqueta' => $m->etiqueta, 'icono' => $m->icono, 'total' => $m->total()];
                }
            }
            if ($items) {
                $out[$k] = ['nombre' => $g[0], 'detalle' => $g[1], 'icono' => $g[2], 'items' => $items];
            }
        }
        return $out;
    }

    /** Todos los módulos permitidos (para el buscador Ctrl K). */
    public static function todos($rol)
    {
        $l = [];
        foreach (self::GRUPOS as $g) {
            foreach ($g[3] as $slug) {
                if (Auth::puede($slug, $rol) && ($m = self::modulo($slug))) {
                    $l[] = ['slug' => $slug, 'etiqueta' => $m->etiqueta, 'icono' => $m->icono];
                }
            }
        }
        return $l;
    }
}
