<?php

/**
 * Enrutador para el servidor de desarrollo de PHP:
 *   php -S 127.0.0.1:8431 router.php
 * Sirve solo archivos de /public como estáticos; todo lo demás va a la aplicación.
 */
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$archivo = realpath(__DIR__ . $ruta);
$publico = realpath(__DIR__ . '/public');

if ($archivo && $publico && strpos($archivo, $publico . DIRECTORY_SEPARATOR) === 0 && is_file($archivo) && substr($archivo, -4) !== '.php') {
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/public/index.php';
