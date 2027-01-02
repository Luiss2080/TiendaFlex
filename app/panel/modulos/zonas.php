<?php

return [
    'slug' => 'zonas', 'etiqueta' => 'Zonas de envío', 'titulo' => ['Zonas de', 'envío'], 'icono' => 'map-pin', 'color' => 'turquesa',
    'texto' => 'Anillos y barrios de Santa Cruz con su costo y tiempo de entrega.',
    'tabla' => 'shipping_zones', 'alias' => 'z',
    'from' => 'shipping_zones z', 'select' => 'z.*, (SELECT COUNT(*) FROM orders o WHERE o.zone_id = z.id) AS pedidos', 'orden' => 'z.ring, z.name',
    'buscar' => ['z.name', 'z.description'],
    'tabs' => ['col' => 'z.active', 'opciones' => [['1', 'Activas', 'check-circle'], ['0', 'Inactivas', 'x']]],
    'filtros' => [['name' => 'anillo', 'label' => 'Anillo', 'col' => 'z.ring', 'opciones' => [['1', '1.er anillo'], ['2', '2.º anillo'], ['3', '3.er anillo'], ['4', '4.º anillo'], ['5', '5.º anillo'], ['6', '6.º anillo']]]],
    'cifras' => [
        ['label' => 'Zonas', 'sql' => 'SELECT COUNT(*) v FROM shipping_zones', 'icono' => 'map-pin', 'color' => 'violeta', 'nota' => 'cubiertas'],
        ['label' => 'Envío medio', 'dato' => 'SELECT CONCAT(COUNT(*), \' zonas activas\') v FROM shipping_zones WHERE active = 1', 'sql' => 'SELECT COALESCE(AVG(price),0) v FROM shipping_zones WHERE active = 1', 'icono' => 'banknote', 'color' => 'naranja', 'formato' => 'dinero', 'nota' => 'por pedido'],
        ['label' => 'Entrega más rápida', 'dato' => 'SELECT CONCAT(\'Más lejana: \', COALESCE(MAX(eta_minutes),0), \' min\') v FROM shipping_zones WHERE active = 1', 'sql' => 'SELECT COALESCE(MIN(eta_minutes),0) v FROM shipping_zones WHERE active = 1', 'icono' => 'clock', 'color' => 'turquesa', 'nota' => 'minutos'],
        ['label' => 'Pedidos con zona', 'dato' => 'SELECT CONCAT(COUNT(*), \' pedidos en total\') v FROM orders', 'sql' => 'SELECT COUNT(*) v FROM orders WHERE zone_id IS NOT NULL', 'icono' => 'receipt', 'color' => 'violeta', 'nota' => 'registrados'],
    ],
    'columnas' => [
        ['key' => 'name', 'label' => 'Zona', 'icono' => 'map-pin', 'tipo' => 'texto'],
        ['key' => 'ring', 'label' => 'Anillo', 'icono' => 'navigation', 'tipo' => 'numero'],
        ['key' => 'price', 'label' => 'Envío', 'icono' => 'banknote', 'tipo' => 'dinero'],
        ['key' => 'eta_minutes', 'label' => 'Minutos', 'icono' => 'clock', 'tipo' => 'numero'],
        ['key' => 'pedidos', 'label' => 'Pedidos', 'icono' => 'receipt', 'tipo' => 'numero'],
        ['key' => 'active', 'label' => 'Estado', 'icono' => 'check-circle', 'tipo' => 'bool'],
    ],
    'campos' => [
        ['name' => 'name', 'label' => 'Nombre de la zona', 'tipo' => 'text', 'req' => true, 'max' => 120],
        ['name' => 'ring', 'label' => 'Anillo (1 al 6)', 'tipo' => 'number', 'req' => true, 'min' => 1],
        ['name' => 'price', 'label' => 'Costo de envío (Bs)', 'tipo' => 'number', 'req' => true, 'min' => 0],
        ['name' => 'eta_minutes', 'label' => 'Tiempo estimado (min)', 'tipo' => 'number', 'req' => true, 'min' => 15],
        ['name' => 'description', 'label' => 'Calles y barrios', 'tipo' => 'textarea', 'max' => 255],
        ['name' => 'active', 'label' => 'Zona activa', 'tipo' => 'checkbox', 'defecto' => true],
    ],
    'ver' => [
        'titulo' => 'name', 'subtitulo' => 'description', 'cifras' => [['Envío', 'price', 'dinero'], ['Minutos', 'eta_minutes', 'numero']], 'estados' => [['active', 'bool']],
        'datos' => [['Anillo', 'ring', 'numero', 'navigation'], ['Pedidos en esta zona', 'pedidos', 'numero', 'receipt']],
    ],
    'singular' => ['zona', 'f'],
    'detalle' => fn($f, $db) => Detalle::pedidos($db, 'o.zone_id = :i', ['i' => $f['id']], 'Todavía no hay pedidos a esta zona.'),
];
