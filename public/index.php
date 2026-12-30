<?php

// Autoload por carpetas de la aplicación
spl_autoload_register(function ($clase) {
    $raiz = __DIR__ . '/../app/';
    foreach (['core', 'controllers', 'models', 'middlewares', 'services', 'panel'] as $dir) {
        $archivo = $raiz . $dir . '/' . $clase . '.php';
        if (is_file($archivo)) {
            require_once $archivo;
            return;
        }
    }
});

require_once __DIR__ . '/../app/helpers/functions.php';

App::getInstance()->run();
