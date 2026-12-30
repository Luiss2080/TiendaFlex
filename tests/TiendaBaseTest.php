<?php

/** Pruebas con la base `tiendaflex_test`: carrito, chat, pedidos, seguimiento y sembrador. */
class TiendaBaseTest extends TestCase
{
    private function lista()
    {
        if (!base_de_pruebas()) {
            return false;
        }
        Database::reset();
        return true;
    }

    public function testSembradorEsIdempotente()
    {
        if (!$this->lista()) { return; }
        $db = Database::getInstance();
        $a = (int)$db->selectOne('SELECT COUNT(*) c FROM products')['c'];
        $pdo = $db->getConnection();
        (new Sembrador($pdo, 'tiendaflex_test'))->ejecutar([]);
        $this->assertSame($a, (int)$db->selectOne('SELECT COUNT(*) c FROM products')['c']);
        $this->assertTrue($a >= 24);
    }

    public function testSembradorRechazaOtrasBases()
    {
        if (!$this->lista()) { return; }
        $falla = false;
        try {
            new Sembrador(Database::getInstance()->getConnection(), 'otra_base');
        } catch (RuntimeException $e) {
            $falla = true;
        }
        $this->assertTrue($falla, 'Debe negarse a sembrar bases ajenas');
    }

    public function testCarritoUsaPreciosDelServidor()
    {
        if (!$this->lista()) { return; }
        Session::set(CartService::SESSION_KEY, []);
        $p = (new Product())->featured(1)[0];
        $c = new CartService();
        $this->assertTrue($c->add($p['id'], 2));
        $r = $c->resumen(10);
        $this->assertSame(2, $r['unidades']);
        $this->assertSame(round($p['final_price'] * 2 + 10, 2), round($r['total'], 2));
        $c->clear();
    }

    public function testCarritoLimitaPorStockYMaximo()
    {
        if (!$this->lista()) { return; }
        $c = new CartService();
        $c->clear();
        $p = (new Product())->featured(1)[0];
        $c->add($p['id'], 999);
        $this->assertTrue($c->count() <= min((int)$p['stock'], CartService::MAX_POR_ARTICULO));
        $c->clear();
    }

    public function testCarritoRechazaProductoInexistente()
    {
        if (!$this->lista()) { return; }
        $this->assertFalse((new CartService())->add(99999999, 1));
    }

    public function testChatResponderEnvioConDatosReales()
    {
        if (!$this->lista()) { return; }
        $chat = new ChatService();
        $this->assertSame('envio', $chat->intencion('¿Cuánto cuesta el envío?'));
        $this->assertSame('pago', $chat->intencion('puedo pagar con QR'));
        $r = $chat->responder('envio', new DateTimeImmutable('2026-12-30 10:00'));
        $this->assertTrue(is_array($r) && !empty($r['texto']));
    }

    public function testSeguimientoExigeTelefono()
    {
        if (!$this->lista()) { return; }
        $o = Database::getInstance()->selectOne("SELECT order_number, customer_phone FROM orders ORDER BY id LIMIT 1");
        $m = new Order();
        $this->assertTrue($m->track($o['order_number'], $o['customer_phone']) !== null);
        $this->assertTrue($m->track($o['order_number'], '00000000') === null);
        $this->assertTrue($m->track($o['order_number'], '') === null);
    }

    public function testPedidoDescuentaStockDeFormaAtomica()
    {
        if (!$this->lista()) { return; }
        $db = Database::getInstance();
        $p = $db->selectOne('SELECT id, stock FROM products WHERE stock > 2 AND active = 1 LIMIT 1');
        $zona = $db->selectOne('SELECT * FROM shipping_zones LIMIT 1');
        $num = (new Order())->place([['product' => (new Product())->byId($p['id']), 'quantity' => 2]],
            ['name' => 'Cliente de prueba', 'phone' => '+591 70000999', 'email' => 'p@x.example', 'address' => 'Calle de ejemplo 1'], $zona, 'contra_entrega');
        $this->assertTrue(strpos($num, 'TF-') === 0);
        $this->assertSame((int)$p['stock'] - 2, (int)$db->selectOne('SELECT stock FROM products WHERE id = :i', ['i' => $p['id']])['stock']);
    }

    public function testPedidoSinStockSeRechazaYNoDejaRastro()
    {
        if (!$this->lista()) { return; }
        $db = Database::getInstance();
        $p = (new Product())->byId($db->selectOne('SELECT id FROM products WHERE stock > 0 LIMIT 1')['id']);
        $antes = (int)$db->selectOne('SELECT COUNT(*) c FROM orders')['c'];
        $falla = false;
        try {
            (new Order())->place([['product' => $p, 'quantity' => 99999]], ['name' => 'x', 'phone' => '70000000', 'email' => '', 'address' => 'y'], $db->selectOne('SELECT * FROM shipping_zones LIMIT 1'), 'contra_entrega');
        } catch (RuntimeException $e) {
            $falla = true;
        }
        $this->assertTrue($falla);
        $this->assertSame($antes, (int)$db->selectOne('SELECT COUNT(*) c FROM orders')['c']);
    }

    public function testLineaDeTiempo()
    {
        $t = Order::timeline('en_camino');
        $this->assertSame(4, count($t));
        $this->assertTrue($t[2]['actual'] && $t[1]['hecho'] && !$t[3]['hecho']);
        foreach (Order::timeline('cancelado') as $paso) {
            $this->assertFalse($paso['hecho']);
        }
    }
}
