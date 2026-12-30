<?php

/** Cifras y series del tablero principal del panel. */
class ResumenService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    private function uno($sql, $p = [])
    {
        return $this->db->selectOne($sql, $p)['v'] ?? 0;
    }

    public function cifras()
    {
        return [
            ['label' => 'Ventas del mes', 'valor' => $this->uno("SELECT COALESCE(SUM(total_amount),0) v FROM orders WHERE status <> 'cancelado' AND created_at >= DATE_FORMAT(NOW(), '%Y-%m-01')"), 'formato' => 'dinero', 'icono' => 'banknote', 'color' => 'violeta', 'nota' => 'pedidos no cancelados'],
            ['label' => 'Pedidos hoy', 'valor' => $this->uno('SELECT COUNT(*) v FROM orders WHERE DATE(created_at) = CURDATE()'), 'icono' => 'receipt', 'color' => 'naranja', 'nota' => 'recibidos'],
            ['label' => 'Por entregar', 'valor' => $this->uno("SELECT COUNT(*) v FROM orders WHERE status IN ('pendiente','preparando','en_camino')"), 'icono' => 'truck', 'color' => 'turquesa', 'nota' => 'en curso'],
            ['label' => 'Stock bajo', 'valor' => $this->uno('SELECT COUNT(*) v FROM products WHERE stock < 11 AND active = 1'), 'icono' => 'alert-triangle', 'color' => 'naranja', 'nota' => '10 unidades o menos'],
        ];
    }

    /** Ventas por día de los últimos 14 días (rellena con ceros). */
    public function ventasDiarias($dias = 14)
    {
        $filas = $this->db->select("SELECT DATE(created_at) d, SUM(total_amount) t FROM orders WHERE status <> 'cancelado' AND created_at >= (CURDATE() - INTERVAL " . ((int)$dias - 1) . " DAY) GROUP BY DATE(created_at)");
        $mapa = array_column($filas, 't', 'd');
        $out = [];
        for ($i = $dias - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i day"));
            $out[] = ['dia' => $d, 'total' => (float)($mapa[$d] ?? 0)];
        }
        return $out;
    }

    public function porEstado()
    {
        $filas = $this->db->select('SELECT status k, COUNT(*) n FROM orders GROUP BY status');
        return array_column($filas, 'n', 'k');
    }

    public function ultimosPedidos($n = 6)
    {
        return $this->db->select('SELECT o.*, z.name AS zona FROM orders o LEFT JOIN shipping_zones z ON z.id = o.zone_id ORDER BY o.created_at DESC, o.id DESC LIMIT ' . (int)$n);
    }

    public function stockBajo($n = 5)
    {
        return $this->db->select('SELECT id, name, sku, stock, image FROM products WHERE active = 1 AND stock < 11 ORDER BY stock, name LIMIT ' . (int)$n);
    }

    public function masVendidos($n = 5)
    {
        return $this->db->select("SELECT i.product_name AS name, SUM(i.quantity) AS unidades, SUM(i.total) AS total FROM order_items i JOIN orders o ON o.id = i.order_id WHERE o.status <> 'cancelado' GROUP BY i.product_name ORDER BY unidades DESC LIMIT " . (int)$n);
    }
}
