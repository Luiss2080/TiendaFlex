<?php

class Order extends Model
{
    protected $table = 'orders';

    /**
     * Crea un pedido con sus líneas y un pago SIMULADO, todo en una transacción.
     * $lineas: [['product' => fila de producto, 'quantity' => n]], precios ya resueltos en el servidor.
     */
    public function place(array $lineas, array $cliente, array $zona, $metodo)
    {
        if (!$lineas) {
            throw new InvalidArgumentException('El carrito está vacío.');
        }
        $this->db->beginTransaction();
        try {
            $subtotal = 0;
            foreach ($lineas as $l) {
                $stmt = $this->db->query("UPDATE products SET stock = stock - :q WHERE id = :id AND stock >= :q2",
                    ["q" => $l["quantity"], "q2" => $l["quantity"], "id" => $l["product"]["id"]]);
                if ($stmt->rowCount() !== 1) {
                    throw new RuntimeException("No hay stock suficiente de " . $l["product"]["name"] . ".");
                }
                $subtotal += $l['product']['final_price'] * $l['quantity'];
            }
            $envio = (float)$zona['price'];
            $pagado = $metodo !== 'contra_entrega';
            $id = $this->db->insert('orders', [
                'order_number' => 'TF-TMP-' . bin2hex(random_bytes(4)),
                'user_id' => $cliente['user_id'] ?? null,
                'customer_name' => $cliente['name'],
                'customer_phone' => $cliente['phone'],
                'customer_email' => $cliente['email'] ?: null,
                'zone_id' => $zona['id'],
                'address' => $cliente['address'],
                'status' => 'pendiente',
                'payment_status' => $pagado ? 'pagado' : 'pendiente',
                'payment_method' => $metodo,
                'subtotal' => $subtotal,
                'shipping_amount' => $envio,
                'discount_amount' => 0,
                'total_amount' => $subtotal + $envio,
                'notes' => $cliente['notes'] ?: null,
            ]);
            $numero = numero_pedido($id);
            $this->db->update('orders', ['order_number' => $numero], 'id = :id', ['id' => $id]);
            foreach ($lineas as $l) {
                $this->db->insert('order_items', [
                    'order_id' => $id, 'product_id' => $l['product']['id'], 'product_name' => $l['product']['name'],
                    'product_sku' => $l['product']['sku'], 'quantity' => $l['quantity'],
                    'price' => $l['product']['final_price'], 'total' => $l['product']['final_price'] * $l['quantity'],
                ]);
            }
            $this->db->insert('payments', [
                'order_id' => $id, 'method' => $metodo, 'reference' => 'SIM-' . strtoupper(bin2hex(random_bytes(5))),
                'amount' => $subtotal + $envio, 'status' => $pagado ? 'completado' : 'pendiente',
            ]);
            $this->db->commit();
            return $numero;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /** Cuántos pedidos llegaron a su destino: es la cifra que muestra la portada. */
    public function entregados()
    {
        return (int)($this->db->selectOne("SELECT COUNT(*) v FROM orders WHERE status = 'entregado'")['v'] ?? 0);
    }

    public function byNumber($numero)
    {
        $o = $this->db->selectOne('SELECT o.*, z.name AS zone_name, z.eta_minutes FROM orders o
            LEFT JOIN shipping_zones z ON z.id = o.zone_id WHERE o.order_number = :n', ['n' => strtoupper(trim($numero))]);
        if ($o) {
            $o['items'] = $this->db->select('SELECT * FROM order_items WHERE order_id = :i ORDER BY id', ['i' => $o['id']]);
        }
        return $o;
    }

    /** Seguimiento público: exige número de pedido y los últimos 8 dígitos del teléfono. */
    public function track($numero, $telefono)
    {
        $o = $this->byNumber($numero);
        if (!$o) {
            return null;
        }
        $a = substr(preg_replace('/\D/', '', $o['customer_phone']), -8);
        $b = substr(preg_replace('/\D/', '', (string)$telefono), -8);
        return ($b !== '' && hash_equals($a, $b)) ? $o : null;
    }

    /** Pasos de la línea de tiempo según el estado actual. */
    public static function timeline($estado)
    {
        $pasos = [['pendiente', 'Pedido recibido', 'receipt'], ['preparando', 'Preparando', 'package'],
            ['en_camino', 'En camino', 'truck'], ['entregado', 'Entregado', 'package-check']];
        $idx = array_search($estado, array_column($pasos, 0), true);
        $out = [];
        foreach ($pasos as $i => $p) {
            $out[] = ['clave' => $p[0], 'etiqueta' => $p[1], 'icono' => $p[2], 'hecho' => $estado !== 'cancelado' && $idx !== false && $i <= $idx, 'actual' => $i === $idx];
        }
        return $out;
    }
}
