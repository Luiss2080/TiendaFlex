<?php
/**
 * Crea la base (si no existe) y aplica database/schema.sql.
 * Uso: php bin/migrar.php [--test]   (--test usa la base *_test)
 */
require_once __DIR__ . '/../app/core/Env.php';
Env::load();
if (in_array('--test', $argv, true)) {
    $_ENV['DB_NAME'] = ($_ENV['DB_NAME'] ?? 'tiendaflex') . '_test';
}
$nombre = $_ENV['DB_NAME'] ?? 'tiendaflex';
if (!preg_match('/^[a-z0-9_]+$/i', $nombre)) {
    fwrite(STDERR, "Nombre de base inválido\n");
    exit(1);
}
$dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $_ENV['DB_HOST'] ?? '127.0.0.1', $_ENV['DB_PORT'] ?? '3306');
$pdo = new PDO($dsn, $_ENV['DB_USER'] ?? 'root', $_ENV['DB_PASS'] ?? '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `$nombre` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `$nombre`");
$sql = file_get_contents(__DIR__ . '/../database/schema.sql');
foreach (array_filter(array_map('trim', explode(';', preg_replace('/^--.*$/m', '', $sql)))) as $sentencia) {
    $pdo->exec($sentencia);
}
echo "Esquema aplicado en la base $nombre\n";
