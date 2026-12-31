<?php

return [
    'slug' => 'marcas', 'etiqueta' => 'Marcas', 'titulo' => ['Marcas', 'aliadas'], 'icono' => 'badge-check', 'color' => 'turquesa',
    'texto' => 'Las marcas (ficticias) cuyos productos vende la tienda.',
    'tabla' => 'brands', 'alias' => 'b',
    'from' => 'brands b', 'select' => 'b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id) AS productos', 'orden' => 'b.name',
    'buscar' => ['b.name', 'b.description'],
    'tabs' => ['col' => 'b.active', 'opciones' => [['1', 'Activas', 'check-circle'], ['0', 'Inactivas', 'x']]],
    'cifras' => [
        ['label' => 'Marcas', 'sql' => 'SELECT COUNT(*) v FROM brands', 'icono' => 'badge-check', 'color' => 'turquesa', 'nota' => 'registradas'],
        ['label' => 'Activas', 'anillo' => true, 'sql' => 'SELECT COUNT(*) v FROM brands WHERE active = 1', 'icono' => 'check-circle', 'color' => 'violeta', 'nota' => 'visibles'],
        ['label' => 'Con productos', 'anillo' => true, 'sql' => 'SELECT COUNT(DISTINCT brand_id) v FROM products', 'icono' => 'package', 'color' => 'naranja', 'nota' => 'en catálogo'],
        ['label' => 'Productos', 'dato' => 'SELECT CONCAT(SUM(brand_id IS NULL), \' sin marca\') v FROM products', 'sql' => 'SELECT COUNT(*) v FROM products WHERE brand_id IS NOT NULL', 'icono' => 'boxes', 'color' => 'turquesa', 'nota' => 'con marca'],
    ],
    'columnas' => [
        ['key' => 'name', 'label' => 'Marca', 'icono' => 'badge-check', 'tipo' => 'texto'],
        ['key' => 'description', 'label' => 'Descripción', 'icono' => 'file-text', 'tipo' => 'largo'],
        ['key' => 'productos', 'label' => 'Productos', 'icono' => 'package', 'tipo' => 'numero'],
        ['key' => 'active', 'label' => 'Estado', 'icono' => 'check-circle', 'tipo' => 'bool'],
    ],
    'campos' => [
        ['name' => 'name', 'label' => 'Nombre', 'tipo' => 'text', 'req' => true, 'max' => 120],
        ['name' => 'description', 'label' => 'Descripción', 'tipo' => 'textarea'],
        ['name' => 'active', 'label' => 'Activa', 'tipo' => 'checkbox', 'defecto' => true],
    ],
    'antes' => function ($d, $id) {
        if (!$id) {
            $d['slug'] = str_slug($d['name']);
        }
        return $d;
    },
    'ver' => [
        'titulo' => 'name', 'subtitulo' => 'slug', 'cifras' => [['Productos', 'productos', 'numero']], 'estados' => [['active', 'bool']],
        'datos' => [['Descripción', 'description', 'texto', 'file-text'], ['Registrada', 'created_at', 'fechahora', 'calendar']],
    ],
    'singular' => ['marca', 'f'],
    'detalle' => fn($f, $db) => Detalle::productos($db, 'brand_id = :i', ['i' => $f['id']], 'Esta marca todavía no tiene productos.'),
];
