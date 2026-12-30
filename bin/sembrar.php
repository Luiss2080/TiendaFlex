<?php
/**
 * Siembra datos de ejemplo (ficticios, idempotente). Uso: php bin/sembrar.php [--test]
 * Las cuentas del personal salen de las variables ACCESO_* del .env (nunca del código).
 */
require_once __DIR__ . '/../app/core/Env.php';
require_once __DIR__ . '/../database/Sembrador.php';
Env::load();
if (in_array('--test', $argv, true)) {
    $_ENV['DB_NAME'] = ($_ENV['DB_NAME'] ?? 'tiendaflex') . '_test';
}
$base = $_ENV['DB_NAME'] ?? 'tiendaflex';
$pdo = new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $_ENV['DB_HOST'] ?? '127.0.0.1', $_ENV['DB_PORT'] ?? '3306', $base),
    $_ENV['DB_USER'] ?? 'root', $_ENV['DB_PASS'] ?? '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$cuentas = [];
foreach (['ADMIN' => ['admin', 'Administración de ejemplo'], 'VENTAS' => ['ventas', 'Ventas de ejemplo'], 'ALMACEN' => ['almacen', 'Almacén de ejemplo']] as $k => $d) {
    $correo = $_ENV["ACCESO_{$k}_EMAIL"] ?? '';
    $clave = $_ENV["ACCESO_{$k}_CLAVE"] ?? '';
    if ($correo !== '' && $clave !== '') {
        $cuentas[] = ['name' => $d[1], 'email' => $correo, 'clave' => $clave, 'role' => $d[0], 'phone' => '+591 70000001'];
    }
}
(new Sembrador($pdo, $base))->ejecutar($cuentas);
echo "Datos de ejemplo sembrados en $base (" . count($cuentas) . " cuentas del personal)\n";
