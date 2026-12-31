<?php

/** Acceso al panel por correo y contraseña, con roles y límite de intentos. */
class Auth
{
    const INTENTOS_MAX = 5;
    const BLOQUEO_SEG = 300;

    /** Módulos del panel permitidos por rol. '*' = todos. */
    const PERMISOS = [
        'admin' => '*',
        'ventas' => ['pedidos', 'pagos', 'clientes', 'resenas', 'mensajes'],
        'almacen' => ['productos', 'categorias', 'marcas', 'zonas'],
    ];

    public static function intentar($correo, $clave)
    {
        if (self::bloqueado()) {
            return 'Demasiados intentos. Espera unos minutos e inténtalo de nuevo.';
        }
        $u = (new User())->byEmail($correo);
        $ok = $u && (int)$u['active'] === 1 && $u['role'] !== 'cliente' && password_verify((string)$clave, $u['password']);
        if (!$ok) {
            Session::set('login_fallos', (int)Session::get('login_fallos', 0) + 1);
            Session::set('login_ultimo', time());
            return 'Correo o contraseña incorrectos.';
        }
        Session::remove('login_fallos');
        Session::login($u['id'], ['name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']]);
        Session::set('csrf_token', bin2hex(random_bytes(32)));
        Database::getInstance()->update('users', ['last_login_at' => date('Y-m-d H:i:s')], 'id = :i', ['i' => $u['id']]);
        return true;
    }

    public static function bloqueado()
    {
        return (int)Session::get('login_fallos', 0) >= self::INTENTOS_MAX
            && time() - (int)Session::get('login_ultimo', 0) < self::BLOQUEO_SEG;
    }

    public static function usuario($clave = null)
    {
        return Session::isAuthenticated() ? Session::getUserData($clave) : null;
    }

    public static function rol()
    {
        return self::usuario('role');
    }

    /** ¿El registro es la cuenta con la que se inició sesión? Evita quedarse sin acceso al borrarla. */
    public static function esPropia($modulo, $id)
    {
        return $modulo === 'usuarios' && (int)$id > 0 && (int)Session::getUserId() === (int)$id;
    }

    public static function puede($modulo, $rol = null)
    {
        $rol = $rol ?: self::rol();
        $p = self::PERMISOS[$rol] ?? [];
        return $p === '*' || in_array($modulo, (array)$p, true);
    }

    /** Cuentas del «Acceso rápido por rol»: solo en desarrollo y solo si hay variables definidas. */
    public static function accesoRapido()
    {
        if (!es_local()) {
            return [];
        }
        $out = [];
        foreach (['ADMIN' => 'admin', 'VENTAS' => 'ventas', 'ALMACEN' => 'almacen'] as $k => $rol) {
            $correo = $_ENV["ACCESO_{$k}_EMAIL"] ?? '';
            $clave = $_ENV["ACCESO_{$k}_CLAVE"] ?? '';
            if ($correo !== '' && $clave !== '') {
                $out[] = ['rol' => $rol, 'correo' => $correo, 'clave' => $clave];
            }
        }
        return $out;
    }
}
