<?php
/**
 * Borra de la base de desarrollo lo que crean los e2e (pedido, pago, reseña y mensaje de prueba)
 * y devuelve el stock que descontó el pedido. Los datos sembrados no se tocan.
 * Uso: php bin/limpiar-pruebas.php
 */
require_once __DIR__ . '/../app/core/Env.php';
Env::load();
if (($_ENV['APP_ENV'] ?? 'production') !== 'local') {
    fwrite(STDERR, "Solo corre con APP_ENV=local.\n");
    exit(1);
}
$nombre = $_ENV['DB_NAME'] ?? 'tiendaflex';
if (!preg_match('/^[a-z0-9_]+$/i', $nombre)) {
    fwrite(STDERR, "Nombre de base inválido\n");
    exit(1);
}
$pdo = new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $_ENV['DB_HOST'] ?? '127.0.0.1', $_ENV['DB_PORT'] ?? '3306', $nombre), $_ENV['DB_USER'] ?? 'root', $_ENV['DB_PASS'] ?? '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$marca = 'e2e-prueba@tiendaflex.example';
$pdo->exec("UPDATE products p JOIN (SELECT oi.product_id, SUM(oi.quantity) q FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE o.customer_email = '$marca' GROUP BY oi.product_id) t ON t.product_id = p.id SET p.stock = p.stock + t.q");
$n = [];
$n['pagos'] = $pdo->exec("DELETE pa FROM payments pa JOIN orders o ON o.id = pa.order_id WHERE o.customer_email = '$marca'");
$n['pedidos'] = $pdo->exec("DELETE FROM orders WHERE customer_email = '$marca'");
$n['reseñas'] = $pdo->exec("DELETE FROM reviews WHERE author = 'Prueba e2e' AND comment LIKE '[e2e]%'");
$n['mensajes'] = $pdo->exec("DELETE FROM contact_messages WHERE email = '$marca' OR message LIKE '[e2e]%'");
echo 'Limpieza: ' . json_encode($n, JSON_UNESCAPED_UNICODE) . "\n";
