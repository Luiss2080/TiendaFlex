<?php

/**
 * Bootstrap de las pruebas. Usa SIEMPRE la base `tiendaflex_test` (nunca la de desarrollo)
 * y la deja migrada y sembrada. Si MySQL no responde, las pruebas con base se marcan como omitidas.
 */

error_reporting(E_ALL);

define('TESTS_ROOT', __DIR__);
define('APP_ROOT', dirname(__DIR__));

spl_autoload_register(function ($class) {
    foreach (['core', 'controllers', 'models', 'middlewares', 'services', 'panel'] as $d) {
        $file = APP_ROOT . "/app/$d/$class.php";
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once APP_ROOT . '/app/core/Env.php';
Env::load(APP_ROOT . '/.env.testing');
if (!is_file(APP_ROOT . '/.env.testing')) {
    Env::load(APP_ROOT . '/.env.testing.example');
}
$_ENV['DB_NAME'] = $_ENV['DB_NAME'] ?? 'tiendaflex_test';
if (substr($_ENV['DB_NAME'], -5) !== '_test') {
    $_ENV['DB_NAME'] = 'tiendaflex_test'; // salvaguarda: las pruebas jamás tocan otra base
}
$_ENV['APP_ENV'] = 'testing';

require_once APP_ROOT . '/app/helpers/functions.php';
require_once TESTS_ROOT . '/TestCase.php';

/** ¿Hay base de pruebas disponible? Se intenta preparar una sola vez. */
function base_de_pruebas()
{
    static $ok = null;
    if ($ok !== null) {
        return $ok;
    }
    try {
        $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $_ENV['DB_HOST'] ?? '127.0.0.1', $_ENV['DB_PORT'] ?? '3306');
        $pdo = new PDO($dsn, $_ENV['DB_USER'] ?? 'root', $_ENV['DB_PASS'] ?? '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `tiendaflex_test` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $pdo->exec('USE `tiendaflex_test`');
        $sql = preg_replace('/^--.*$/m', '', file_get_contents(APP_ROOT . '/database/schema.sql'));
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $s) {
            $pdo->exec($s);
        }
        require_once APP_ROOT . '/database/Sembrador.php';
        (new Sembrador($pdo, 'tiendaflex_test'))->ejecutar([]);
        $ok = true;
    } catch (Throwable $e) {
        fwrite(STDERR, "Aviso: sin base de pruebas, se omiten esas pruebas (" . get_class($e) . ").\n");
        $ok = false;
    }
    return $ok;
}
