<?php

return [
    'slug' => 'productos', 'etiqueta' => 'Productos', 'titulo' => ['Catálogo de', 'productos'], 'icono' => 'package', 'color' => 'violeta',
    'texto' => 'Precios, stock y visibilidad de cada artículo de la tienda.',
    'tabla' => 'products', 'alias' => 'p',
    'from' => 'products p JOIN categories c ON c.id = p.category_id LEFT JOIN brands b ON b.id = p.brand_id',
    'select' => 'p.*, c.name AS categoria, b.name AS marca, COALESCE(p.sale_price, p.price) AS precio_final', 'orden' => 'p.id DESC',
    'buscar' => ['p.name', 'p.sku', 'b.name', 'c.name'],
    'tabs' => ['col' => 'p.active', 'opciones' => [['1', 'Activos', 'check-circle'], ['0', 'Ocultos', 'x']]],
    'filtros' => [
        ['name' => 'categoria', 'label' => 'Categoría', 'col' => 'p.category_id', 'opciones' => 'SELECT id, name FROM categories ORDER BY sort_order'],
        ['name' => 'marca', 'label' => 'Marca', 'col' => 'p.brand_id', 'opciones' => 'SELECT id, name FROM brands ORDER BY name'],
    ],
    'cifras' => [
        ['label' => 'Productos', 'sql' => 'SELECT COUNT(*) v FROM products', 'icono' => 'package', 'color' => 'violeta', 'nota' => 'en catálogo'],
        ['label' => 'Stock bajo', 'anillo' => true, 'sql' => 'SELECT COUNT(*) v FROM products WHERE stock BETWEEN 1 AND 10', 'icono' => 'alert-triangle', 'color' => 'naranja', 'nota' => '10 o menos'],
        ['label' => 'Agotados', 'anillo' => true, 'sql' => 'SELECT COUNT(*) v FROM products WHERE stock < 1', 'icono' => 'x', 'color' => 'turquesa', 'nota' => 'sin unidades'],
        ['label' => 'Valor en stock', 'dato' => 'SELECT CONCAT(COALESCE(SUM(stock),0), \' unidades\') v FROM products', 'sql' => 'SELECT COALESCE(SUM(stock * COALESCE(sale_price, price)),0) v FROM products', 'icono' => 'banknote', 'color' => 'violeta', 'formato' => 'dinero', 'nota' => 'a precio final'],
    ],
    'columnas' => [
        ['key' => 'name', 'label' => 'Producto', 'icono' => 'package', 'tipo' => 'producto'],
        ['key' => 'categoria', 'label' => 'Categoría', 'icono' => 'tags', 'tipo' => 'texto'],
        ['key' => 'marca', 'label' => 'Marca', 'icono' => 'badge-check', 'tipo' => 'texto'],
        ['key' => 'precio_final', 'label' => 'Precio', 'icono' => 'banknote', 'tipo' => 'dinero'],
        ['key' => 'stock', 'label' => 'Stock', 'icono' => 'boxes', 'tipo' => 'stock'],
        ['key' => 'active', 'label' => 'Estado', 'icono' => 'check-circle', 'tipo' => 'bool'],
    ],
    'campos' => [
        ['name' => 'name', 'label' => 'Nombre', 'tipo' => 'text', 'req' => true, 'max' => 180],
        ['name' => 'sku', 'label' => 'Código SKU', 'tipo' => 'text', 'req' => true, 'max' => 60],
        ['name' => 'category_id', 'label' => 'Categoría', 'tipo' => 'select', 'req' => true, 'opciones' => 'SELECT id, name FROM categories ORDER BY sort_order'],
        ['name' => 'brand_id', 'label' => 'Marca', 'tipo' => 'select', 'opciones' => 'SELECT id, name FROM brands ORDER BY name'],
        ['name' => 'price', 'label' => 'Precio (Bs)', 'tipo' => 'number', 'req' => true, 'min' => 0],
        ['name' => 'sale_price', 'label' => 'Precio de oferta (Bs)', 'tipo' => 'number', 'min' => 0],
        ['name' => 'stock', 'label' => 'Stock', 'tipo' => 'number', 'req' => true, 'min' => 0],
        ['name' => 'badge', 'label' => 'Insignia (Nuevo, Oferta…)', 'tipo' => 'text', 'max' => 40],
        ['name' => 'short_description', 'label' => 'Descripción corta', 'tipo' => 'text', 'max' => 255],
        ['name' => 'description', 'label' => 'Descripción', 'tipo' => 'textarea'],
        ['name' => 'featured', 'label' => 'Destacado en inicio', 'tipo' => 'checkbox'],
        ['name' => 'active', 'label' => 'Visible en la tienda', 'tipo' => 'checkbox', 'defecto' => true],
    ],
    'antes' => function ($d, $id) {
        if (!empty($d['sale_price']) && $d['sale_price'] >= $d['price']) {
            return ['__errores' => ['sale_price' => 'La oferta debe ser menor que el precio normal.']];
        }
        if (!$id) {
            $d['slug'] = str_slug($d['name']) . '-' . substr(bin2hex(random_bytes(2)), 0, 3);
            $d['image'] = 'img/productos/sin-imagen.svg';
        }
        return $d;
    },
    'ver' => [
        'titulo' => 'name', 'subtitulo' => 'categoria', 'imagen' => 'image', 'cifras' => [['Precio', 'precio_final', 'dinero'], ['Stock', 'stock', 'numero']], 'estados' => [['active', 'bool']],
        'datos' => [['SKU', 'sku', 'codigo', 'hash'], ['Marca', 'marca', 'texto', 'badge-check'], ['Precio normal', 'price', 'dinero', 'banknote'], ['Oferta', 'sale_price', 'dinero', 'percent'], ['Descripción corta', 'short_description', 'texto', 'file-text'], ['Creado', 'created_at', 'fechahora', 'calendar']],
    ],
    'singular' => ['producto', 'm'],
];
