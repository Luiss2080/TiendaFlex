<?php

return [
    'slug' => 'clientes', 'etiqueta' => 'Clientes', 'titulo' => ['Cartera de', 'clientes'], 'icono' => 'users', 'color' => 'naranja',
    'texto' => 'Personas de ejemplo que compraron en la tienda.',
    'tabla' => 'users', 'alias' => 'u', 'where' => "u.role = 'cliente'",
    'from' => 'users u', 'select' => "u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS pedidos, (SELECT COALESCE(SUM(o.total_amount),0) FROM orders o WHERE o.user_id = u.id AND o.status <> 'cancelado') AS gastado",
    'orden' => 'u.name ASC',
    'buscar' => ['u.name', 'u.email', 'u.phone', 'u.ci'],
    'tabs' => ['col' => 'u.active', 'opciones' => [['1', 'Activos', 'check-circle'], ['0', 'Inactivos', 'x']]],
    'filtros' => [['name' => 'zona', 'label' => 'Zona', 'col' => 'u.zone', 'opciones' => 'SELECT name AS id, name FROM shipping_zones ORDER BY ring, name']],
    'cifras' => [
        ['label' => 'Clientes', 'sql' => "SELECT COUNT(*) v FROM users WHERE role = 'cliente'", 'icono' => 'users', 'color' => 'naranja', 'nota' => 'registrados'],
        ['label' => 'Con compras', 'anillo' => true, 'sql' => "SELECT COUNT(DISTINCT user_id) v FROM orders WHERE user_id IS NOT NULL", 'icono' => 'shopping-bag', 'color' => 'violeta', 'nota' => 'han comprado'],
        ['label' => 'Gasto total', 'dato' => 'SELECT CONCAT(COUNT(DISTINCT user_id), \' con compras vigentes\') v FROM orders WHERE user_id IS NOT NULL AND status <> \'cancelado\'', 'sql' => "SELECT COALESCE(SUM(total_amount),0) v FROM orders WHERE user_id IS NOT NULL AND status <> 'cancelado'", 'icono' => 'banknote', 'color' => 'turquesa', 'formato' => 'dinero', 'nota' => 'acumulado'],
        ['label' => 'Inactivos', 'anillo' => true, 'sql' => "SELECT COUNT(*) v FROM users WHERE role = 'cliente' AND active = 0", 'icono' => 'x', 'color' => 'naranja', 'nota' => 'sin acceso'],
    ],
    'columnas' => [
        ['key' => 'name', 'label' => 'Cliente', 'icono' => 'user', 'tipo' => 'persona', 'sub' => 'email'],
        ['key' => 'phone', 'label' => 'Teléfono', 'icono' => 'phone', 'tipo' => 'tel'],
        ['key' => 'ci', 'label' => 'CI (ejemplo)', 'icono' => 'id-card', 'tipo' => 'texto'],
        ['key' => 'zone', 'label' => 'Zona', 'icono' => 'map-pin', 'tipo' => 'texto'],
        ['key' => 'pedidos', 'label' => 'Pedidos', 'icono' => 'receipt', 'tipo' => 'numero'],
        ['key' => 'gastado', 'label' => 'Gastado', 'icono' => 'banknote', 'tipo' => 'dinero'],
        ['key' => 'active', 'label' => 'Estado', 'icono' => 'check-circle', 'tipo' => 'bool'],
    ],
    'campos' => [
        ['name' => 'name', 'label' => 'Nombre completo', 'tipo' => 'text', 'req' => true, 'max' => 160],
        ['name' => 'email', 'label' => 'Correo', 'tipo' => 'text', 'req' => true, 'email' => true, 'max' => 180],
        ['name' => 'phone', 'label' => 'Teléfono', 'tipo' => 'text', 'max' => 40],
        ['name' => 'ci', 'label' => 'CI (de ejemplo)', 'tipo' => 'text', 'max' => 30],
        ['name' => 'zone', 'label' => 'Zona', 'tipo' => 'select', 'opciones' => 'SELECT name AS id, name FROM shipping_zones ORDER BY ring, name'],
        ['name' => 'active', 'label' => 'Cliente activo', 'tipo' => 'checkbox', 'defecto' => true],
    ],
    'antes' => function ($d, $id) {
        if (!$id) {
            $d['role'] = 'cliente';
            $d['password'] = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        }
        $d['email'] = mb_strtolower($d['email']);
        return $d;
    },
    'ver' => [
        'titulo' => 'name', 'subtitulo' => 'email', 'cifras' => [['Pedidos', 'pedidos', 'numero'], ['Gastado', 'gastado', 'dinero']], 'estados' => [['active', 'bool']],
        'datos' => [['Teléfono', 'phone', 'tel', 'phone'], ['CI (ejemplo)', 'ci', 'texto', 'id-card'], ['Zona', 'zone', 'texto', 'map-pin'], ['Cliente desde', 'created_at', 'fechahora', 'calendar']],
    ],
    'singular' => ['cliente', 'm'],
    'detalle' => fn($f, $db) => Detalle::pedidos($db, 'o.user_id = :i', ['i' => $f['id']], 'Este cliente todavía no ha comprado.'),
];
