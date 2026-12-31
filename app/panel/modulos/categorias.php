<?php

return [
    'slug' => 'categorias', 'etiqueta' => 'Categorías', 'titulo' => ['Categorías de', 'la tienda'], 'icono' => 'tags', 'color' => 'naranja',
    'texto' => 'Los estantes en los que se agrupan los productos.',
    'tabla' => 'categories', 'alias' => 'c',
    'from' => 'categories c', 'select' => 'c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS productos', 'orden' => 'c.sort_order, c.id',
    'buscar' => ['c.name', 'c.slug'],
    'tabs' => ['col' => 'c.active', 'opciones' => [['1', 'Activas', 'check-circle'], ['0', 'Ocultas', 'x']]],
    'cifras' => [
        ['label' => 'Categorías', 'sql' => 'SELECT COUNT(*) v FROM categories', 'icono' => 'tags', 'color' => 'naranja', 'nota' => 'en total'],
        ['label' => 'Activas', 'anillo' => true, 'sql' => 'SELECT COUNT(*) v FROM categories WHERE active = 1', 'icono' => 'check-circle', 'color' => 'violeta', 'nota' => 'visibles'],
        ['label' => 'Destacadas', 'anillo' => true, 'sql' => 'SELECT COUNT(*) v FROM categories WHERE featured = 1', 'icono' => 'star', 'color' => 'turquesa', 'nota' => 'en inicio'],
        ['label' => 'Productos', 'dato' => 'SELECT CONCAT(COUNT(DISTINCT category_id), \' categorías con productos\') v FROM products', 'sql' => 'SELECT COUNT(*) v FROM products', 'icono' => 'package', 'color' => 'naranja', 'nota' => 'clasificados'],
    ],
    'columnas' => [
        ['key' => 'name', 'label' => 'Categoría', 'icono' => 'tags', 'tipo' => 'texto'],
        ['key' => 'slug', 'label' => 'Dirección', 'icono' => 'external-link', 'tipo' => 'codigo'],
        ['key' => 'productos', 'label' => 'Productos', 'icono' => 'package', 'tipo' => 'numero'],
        ['key' => 'sort_order', 'label' => 'Orden', 'icono' => 'list-checks', 'tipo' => 'numero'],
        ['key' => 'active', 'label' => 'Estado', 'icono' => 'check-circle', 'tipo' => 'bool'],
    ],
    'campos' => [
        ['name' => 'name', 'label' => 'Nombre', 'tipo' => 'text', 'req' => true, 'max' => 120],
        ['name' => 'icon', 'label' => 'Icono', 'tipo' => 'select', 'req' => true, 'opciones' => [['shirt', 'Camiseta'], ['footprints', 'Pasos'], ['watch', 'Reloj'], ['cooking-pot', 'Olla'], ['headphones', 'Audífonos'], ['gift', 'Regalo'], ['tag', 'Etiqueta']]],
        ['name' => 'color', 'label' => 'Color', 'tipo' => 'select', 'req' => true, 'opciones' => [['violeta', 'Violeta'], ['naranja', 'Naranja'], ['turquesa', 'Turquesa']]],
        ['name' => 'sort_order', 'label' => 'Orden', 'tipo' => 'number', 'min' => 0],
        ['name' => 'description', 'label' => 'Descripción', 'tipo' => 'textarea'],
        ['name' => 'featured', 'label' => 'Destacada', 'tipo' => 'checkbox'],
        ['name' => 'active', 'label' => 'Visible', 'tipo' => 'checkbox', 'defecto' => true],
    ],
    'antes' => function ($d, $id) {
        if (!$id) {
            $d['slug'] = str_slug($d['name']);
        }
        $d['sort_order'] = (int)($d['sort_order'] ?? 0);
        return $d;
    },
    'ver' => [
        'titulo' => 'name', 'subtitulo' => 'slug', 'icono_dato' => 'icon', 'cifras' => [['Productos', 'productos', 'numero'], ['Orden', 'sort_order', 'numero']], 'estados' => [['active', 'bool']],
        'datos' => [['Descripción', 'description', 'texto', 'file-text'], ['Creada', 'created_at', 'fechahora', 'calendar']],
    ],
    'singular' => ['categoría', 'f'],
    'detalle' => fn($f, $db) => Detalle::productos($db, 'category_id = :i', ['i' => $f['id']], 'Esta categoría todavía no tiene productos.'),
];
