<?php

return [
    'slug' => 'usuarios', 'etiqueta' => 'Usuarios', 'titulo' => ['Personal con', 'acceso'], 'icono' => 'key-round', 'color' => 'violeta',
    'texto' => 'Cuentas que pueden entrar a este panel y qué módulos ven.',
    'tabla' => 'users', 'alias' => 'u', 'where' => "u.role <> 'cliente'",
    'from' => 'users u', 'select' => 'u.*', 'orden' => 'u.role, u.name',
    'buscar' => ['u.name', 'u.email'],
    'tabs' => ['col' => 'u.role', 'opciones' => [['admin', 'Administradores', 'key-round'], ['ventas', 'Ventas', 'receipt'], ['almacen', 'Almacén', 'boxes']]],
    'cifras' => [
        ['label' => 'Personal', 'sql' => "SELECT COUNT(*) v FROM users WHERE role <> 'cliente'", 'icono' => 'users', 'color' => 'violeta', 'nota' => 'con acceso'],
        ['label' => 'Activos', 'anillo' => true, 'sql' => "SELECT COUNT(*) v FROM users WHERE role <> 'cliente' AND active = 1", 'icono' => 'check-circle', 'color' => 'turquesa', 'nota' => 'pueden entrar'],
        ['label' => 'Administradores', 'anillo' => true, 'sql' => "SELECT COUNT(*) v FROM users WHERE role = 'admin'", 'icono' => 'key-round', 'color' => 'naranja', 'nota' => 'acceso total'],
        ['label' => 'Ingresos recientes', 'dato' => 'SELECT CONCAT(COUNT(*), \' cuentas del personal\') v FROM users WHERE role <> \'cliente\'', 'sql' => "SELECT COUNT(*) v FROM users WHERE role <> 'cliente' AND last_login_at >= (NOW() - INTERVAL 7 DAY)", 'icono' => 'log-in', 'color' => 'violeta', 'nota' => 'esta semana'],
    ],
    'columnas' => [
        ['key' => 'name', 'label' => 'Persona', 'icono' => 'user', 'tipo' => 'persona', 'sub' => 'email'],
        ['key' => 'role', 'label' => 'Rol', 'icono' => 'key-round', 'tipo' => 'estado:rol'],
        ['key' => 'last_login_at', 'label' => 'Último ingreso', 'icono' => 'clock', 'tipo' => 'fechahora'],
        ['key' => 'active', 'label' => 'Estado', 'icono' => 'check-circle', 'tipo' => 'bool'],
    ],
    'campos' => [
        ['name' => 'name', 'label' => 'Nombre', 'tipo' => 'text', 'req' => true, 'max' => 160],
        ['name' => 'email', 'label' => 'Correo', 'tipo' => 'text', 'req' => true, 'email' => true, 'max' => 180],
        ['name' => 'role', 'label' => 'Rol', 'tipo' => 'select', 'req' => true, 'opciones' => [['admin', 'Administrador'], ['ventas', 'Ventas'], ['almacen', 'Almacén']]],
        ['name' => 'password', 'label' => 'Contraseña (mín. 10 caracteres)', 'tipo' => 'password', 'max' => 100],
        ['name' => 'active', 'label' => 'Cuenta activa', 'tipo' => 'checkbox', 'defecto' => true],
    ],
    'antes' => function ($d, $id, $crudo) {
        $clave = (string)($crudo['password'] ?? '');
        unset($d['password']);
        if (!$id && strlen($clave) < 10) {
            return ['__errores' => ['password' => 'La contraseña nueva debe tener al menos 10 caracteres.']];
        }
        if ($clave !== '') {
            if (strlen($clave) < 10) {
                return ['__errores' => ['password' => 'Debe tener al menos 10 caracteres.']];
            }
            $d['password'] = password_hash($clave, PASSWORD_DEFAULT);
        }
        $d['email'] = mb_strtolower($d['email']);
        $d['is_demo'] = 1;
        return $d;
    },
    'ver' => [
        'titulo' => 'name', 'subtitulo' => 'email', 'cifras' => [], 'estados' => [['role', 'estado:rol'], ['active', 'bool']],
        'datos' => [['Último ingreso', 'last_login_at', 'fechahora', 'clock'], ['Creada', 'created_at', 'fechahora', 'calendar']],
    ],
    'singular' => ['usuario', 'm'],
    'detalle' => fn($f, $db) => Detalle::usuario($f, $db),
];
