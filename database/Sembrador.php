<?php

/**
 * Siembra datos de EJEMPLO (ficticios) de forma idempotente: se puede ejecutar
 * muchas veces y siempre deja el mismo resultado. Solo actúa sobre las bases
 * «tiendaflex» y «tiendaflex_test».
 */
class Sembrador
{
    private $pdo;
    private $cat;

    public function __construct(PDO $pdo, $nombreBase)
    {
        if (!in_array($nombreBase, ['tiendaflex', 'tiendaflex_test'], true)) {
            throw new RuntimeException("Por seguridad solo se siembran las bases tiendaflex y tiendaflex_test (recibido: $nombreBase).");
        }
        $this->pdo = $pdo;
        $this->cat = require __DIR__ . '/datos_catalogo.php';
    }

    public function ejecutar(array $cuentasPersonal = [])
    {
        $this->pdo->beginTransaction();
        try {
            $this->categorias();
            $this->marcas();
            $this->productos();
            $this->zonas();
            $this->personal($cuentasPersonal);
            $this->clientes();
            $this->pedidos();
            $this->resenas();
            $this->mensajes();
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function run($sql, array $p = [])
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($p);
        return $s;
    }

    private function id($tabla, $col, $valor)
    {
        return (int)$this->run("SELECT id FROM $tabla WHERE $col = ?", [$valor])->fetchColumn();
    }

    private function categorias()
    {
        foreach ($this->cat['categorias'] as $i => $c) {
            $this->run('INSERT INTO categories (slug, name, icon, color, description, featured, sort_order) VALUES (?,?,?,?,?,1,?)
                ON DUPLICATE KEY UPDATE name = VALUES(name), icon = VALUES(icon), color = VALUES(color), description = VALUES(description), sort_order = VALUES(sort_order)',
                [$c[0], $c[1], $c[2], $c[3], $c[4], $i + 1]);
        }
    }

    private function marcas()
    {
        foreach ($this->cat['marcas'] as $m) {
            $this->run('INSERT INTO brands (slug, name, description) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description)', $m);
        }
    }

    private function productos()
    {
        foreach ($this->cat['productos'] as $i => $p) {
            $this->run('INSERT INTO products (slug, name, category_id, brand_id, price, sale_price, stock, short_description, description, badge, featured, sku, image)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
                ON DUPLICATE KEY UPDATE name = VALUES(name), category_id = VALUES(category_id), brand_id = VALUES(brand_id), price = VALUES(price),
                sale_price = VALUES(sale_price), stock = VALUES(stock), short_description = VALUES(short_description), description = VALUES(description),
                badge = VALUES(badge), featured = VALUES(featured), image = VALUES(image)',
                [$p[0], $p[1], $this->id('categories', 'slug', $p[2]), $this->id('brands', 'slug', $p[3]), $p[4], $p[5], $p[6], $p[7],
                    $p[7] . ' Producto de ejemplo de la tienda ficticia TiendaFlex: garantía de 30 días y cambio dentro de 7 días con tu número de pedido.',
                    $p[8], $p[9], sprintf('TF-%03d', $i + 1), 'img/productos/' . $p[0] . '.svg']);
        }
    }

    private function zonas()
    {
        foreach ($this->cat['zonas'] as $z) {
            $this->run('INSERT INTO shipping_zones (name, ring, price, eta_minutes, description) VALUES (?,?,?,?,?)
                ON DUPLICATE KEY UPDATE ring = VALUES(ring), price = VALUES(price), eta_minutes = VALUES(eta_minutes), description = VALUES(description)', $z);
        }
    }

    /** $cuentas: [['name'=>, 'email'=>, 'clave'=>, 'role'=>]] (salen de variables de entorno). */
    private function personal(array $cuentas)
    {
        foreach ($cuentas as $c) {
            $this->run('INSERT INTO users (name, email, password, role, phone, is_demo) VALUES (?,?,?,?,?,1)
                ON DUPLICATE KEY UPDATE name = VALUES(name), password = VALUES(password), role = VALUES(role), active = 1',
                [$c['name'], mb_strtolower($c['email']), password_hash($c['clave'], PASSWORD_DEFAULT), $c['role'], $c['phone'] ?? null]);
        }
    }

    public static function personas()
    {
        $nombres = ['Mariela', 'Carlos', 'Daniela', 'Rodrigo', 'Fabiola', 'Marcelo', 'Andrea', 'Gustavo', 'Paola', 'Sergio', 'Luciana', 'Diego', 'Ximena', 'Javier', 'Carolina',
            'Hugo', 'Valeria', 'Ramiro', 'Natalia', 'Álvaro', 'Gabriela', 'Edwin', 'Sandra', 'Jhonny', 'Ivana', 'Pablo', 'Lidia', 'Freddy'];
        $apellidos = ['Justiniano', 'Roca', 'Parada', 'Suárez', 'Menacho', 'Vaca', 'Cuéllar', 'Chávez', 'Saucedo', 'Egüez', 'Rivero', 'Moreno', 'Barba', 'Toledo', 'Áñez', 'Peña'];
        $zonas = array_column(require __DIR__ . '/datos_catalogo.php', 0);
        $out = [];
        foreach ($nombres as $i => $n) {
            $a = $apellidos[($i * 3) % count($apellidos)];
            $out[] = ['name' => "$n $a", 'email' => mb_strtolower(strtr("$n.$a", ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'Á' => 'a', 'ñ' => 'n'])) . '@ejemplo.test',
                'phone' => '+591 ' . (70000010 + $i * 7), 'ci' => (string)(9100000 + $i * 137) . ' SC'];
        }
        return $out;
    }

    private function clientes()
    {
        $zonas = array_column($this->cat['zonas'], 0);
        foreach (self::personas() as $i => $c) {
            $this->run('INSERT INTO users (name, email, password, role, phone, ci, zone, is_demo) VALUES (?,?,?,?,?,?,?,1)
                ON DUPLICATE KEY UPDATE name = VALUES(name), phone = VALUES(phone), ci = VALUES(ci), zone = VALUES(zone)',
                [$c['name'], $c['email'], password_hash('sin-acceso-' . $i, PASSWORD_DEFAULT), 'cliente', $c['phone'], $c['ci'], $zonas[$i % count($zonas)]]);
        }
    }

    private function pedidos()
    {
        $personas = self::personas();
        $prods = $this->pdo->query("SELECT id, name, sku, COALESCE(sale_price, price) AS precio FROM products WHERE stock >= 0 ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
        $zonas = $this->pdo->query('SELECT id, price FROM shipping_zones ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        $calles = ['Calle Libertad 214', 'Av. Irala 480', 'Calle Junín 95', 'Av. San Martín 1230', 'Calle Ñuflo de Chávez 310', 'Av. Beni 760',
            'Calle Warnes 42', 'Av. Banzer km 6, Villa Bonita', 'Av. Santos Dumont 1500', 'Calle Cochabamba 188'];
        $metodos = ['qr_simulado', 'tarjeta_simulada', 'contra_entrega', 'qr_simulado'];
        $ahora = time();

        for ($i = 0; $i < 48; $i++) {
            $n = $i + 1;
            $numero = sprintf('TF-EJ-%04d', $n);
            $p = $personas[($i * 5) % count($personas)];
            $z = $zonas[($i * 3) % count($zonas)];
            $dias = (int)floor((47 - $i) * 1.15);
            $fecha = date('Y-m-d H:i:s', $ahora - $dias * 86400 - (($i * 37) % 9) * 3600);
            $estado = $dias > 6 ? ($i % 11 === 0 ? 'cancelado' : 'entregado') : ($dias > 3 ? ($i % 2 ? 'entregado' : 'en_camino') : ($dias > 1 ? 'preparando' : 'pendiente'));
            $metodo = $metodos[$i % 4];
            $pago = $estado === 'cancelado' ? 'reembolsado' : ($metodo === 'contra_entrega' && $estado !== 'entregado' ? 'pendiente' : 'pagado');
            $lineas = [];
            $subtotal = 0;
            for ($k = 0, $cant = 1 + $i % 3; $k < $cant; $k++) {
                $pr = $prods[($i * 7 + $k * 5) % count($prods)];
                $q = 1 + (($i + $k) % 3 === 0 ? 1 : 0);
                $lineas[] = [$pr, $q];
                $subtotal += $pr['precio'] * $q;
            }
            $this->run('INSERT INTO orders (order_number, user_id, customer_name, customer_phone, customer_email, zone_id, address, status, payment_status, payment_method,
                subtotal, shipping_amount, total_amount, notes, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
                ON DUPLICATE KEY UPDATE customer_name = VALUES(customer_name), status = VALUES(status), payment_status = VALUES(payment_status), subtotal = VALUES(subtotal),
                shipping_amount = VALUES(shipping_amount), total_amount = VALUES(total_amount), created_at = VALUES(created_at), zone_id = VALUES(zone_id), address = VALUES(address)',
                [$numero, $this->id('users', 'email', $p['email']) ?: null, $p['name'], $p['phone'], $p['email'], $z['id'], $calles[$i % count($calles)] . ' (ejemplo)',
                    $estado, $pago, $metodo, $subtotal, $z['price'], $subtotal + $z['price'], 'Pedido de ejemplo', $fecha]);
            $oid = $this->id('orders', 'order_number', $numero);
            $this->run('DELETE FROM order_items WHERE order_id = ?', [$oid]);
            $this->run('DELETE FROM payments WHERE order_id = ?', [$oid]);
            foreach ($lineas as $l) {
                $this->run('INSERT INTO order_items (order_id, product_id, product_name, product_sku, quantity, price, total) VALUES (?,?,?,?,?,?,?)',
                    [$oid, $l[0]['id'], $l[0]['name'], $l[0]['sku'], $l[1], $l[0]['precio'], $l[0]['precio'] * $l[1]]);
            }
            $this->run('INSERT INTO payments (order_id, method, reference, amount, status, created_at) VALUES (?,?,?,?,?,?)',
                [$oid, $metodo, sprintf('SIM-EJ-%04d', $n), $subtotal + $z['price'],
                    $pago === 'pagado' ? 'completado' : ($pago === 'reembolsado' ? 'reembolsado' : 'pendiente'), $fecha]);
        }
    }

    private function resenas()
    {
        $this->run("DELETE FROM reviews WHERE author LIKE '% (ejemplo)'");
        $textos = [
            [5, 'Llegó el mismo día en el segundo anillo, justo como prometían.'], [5, 'Muy buena calidad por el precio. La talla vino exacta.'],
            [4, 'Me gustó mucho, el empaque llegó impecable.'], [5, 'Lo compré para un regalo y encantó. Entrega puntual.'],
            [4, 'Buen producto; el color es un poco más oscuro que en la foto.'], [3, 'Cumple, aunque esperaba algo más de stock de tallas.'],
            [5, 'Atención rápida por WhatsApp y cambio sin problemas.'], [4, 'Cómodo y liviano, ideal para el calor.'],
        ];
        $ids = $this->pdo->query('SELECT id FROM products ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
        $p = self::personas();
        foreach ($ids as $i => $pid) {
            for ($k = 0; $k < 1 + $i % 2; $k++) {
                $t = $textos[($i + $k * 3) % count($textos)];
                $this->run('INSERT INTO reviews (product_id, author, rating, comment, approved, created_at) VALUES (?,?,?,?,?,?)',
                    [$pid, $p[($i * 2 + $k) % count($p)]['name'] . ' (ejemplo)', $t[0], $t[1], ($i + $k) % 7 === 3 ? 0 : 1, date('Y-m-d H:i:s', time() - (($i * 2 + $k) % 40) * 86400)]);
            }
        }
    }

    private function mensajes()
    {
        $this->run("DELETE FROM contact_messages WHERE name LIKE '% (ejemplo)'");
        $m = [
            ['Mariela Justiniano', 'Cambio de talla', '¿Puedo cambiar la talla de la chaqueta si no me queda?', 'nuevo'],
            ['Carlos Roca', 'Factura', 'Necesito saber si emiten factura para empresas (consulta de ejemplo).', 'leido'],
            ['Daniela Parada', 'Pedido atrasado', 'Mi pedido TF-EJ-0044 aún no sale, ¿me pueden confirmar?', 'nuevo'],
            ['Rodrigo Suárez', 'Venta por mayor', 'Quiero 30 gorras bordadas para un evento. ¿Hay precio por mayor?', 'respondido'],
            ['Fabiola Menacho', 'Zona de entrega', '¿Llegan hasta la Villa 1.º de Mayo los sábados?', 'respondido'],
            ['Marcelo Vaca', 'Sugerencia', 'Sería genial que tengan más colores en las zapatillas.', 'leido'],
        ];
        foreach ($m as $i => $f) {
            $this->run('INSERT INTO contact_messages (name, email, phone, subject, message, status, created_at) VALUES (?,?,?,?,?,?,?)',
                [$f[0] . ' (ejemplo)', 'contacto' . ($i + 1) . '@ejemplo.test', '+591 ' . (70000500 + $i), $f[1], $f[2], $f[3], date('Y-m-d H:i:s', time() - $i * 43200)]);
        }
    }
}
