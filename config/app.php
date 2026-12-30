<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'TiendaFlex',
    'url' => $_ENV['APP_URL'] ?? '',
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    'timezone' => 'America/La_Paz',
    'whatsapp' => $_ENV['WHATSAPP_NUMBER'] ?? '59170000001',

    'session' => [
        'lifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? 7200),
        'name' => $_ENV['SESSION_NAME'] ?? 'tiendaflex_sesion',
    ],
];
