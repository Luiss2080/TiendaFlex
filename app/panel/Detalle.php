<?php

/** Bloques de datos reales para las ventanas «Ver» del panel: productos, pedidos y actividad relacionados. */
class Detalle
{
    private static function lista(array $filas, $vacio)
    {
        if (!$filas) {
            return '<p class="rounded-2xl bg-slate-50 px-4 py-5 text-sm font-semibold text-slate-500">' . e($vacio) . '</p>';
        }
        return '<ul class="divide-y divide-slate-100 overflow-hidden rounded-2xl bg-slate-50 text-sm">' . implode('', $filas) . '</ul>';
    }

    private static function producto(array $p)
    {
        $img = !empty($p['image']) ? '<img src="' . e(View::asset($p['image'])) . '" alt="" loading="lazy" class="size-10 shrink-0 rounded-xl bg-white object-cover ring-1 ring-slate-200">'
            : '<span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-violeta-100 text-violeta-700">' . icono('package', 'size-5') . '</span>';
        $stock = (int)($p['stock'] ?? 0);
        return '<li class="flex items-center gap-3 px-3 py-2.5 text-left">' . $img . '<span class="min-w-0 flex-1"><strong class="block truncate text-ciruela-900">' . e($p['name']) . '</strong>'
            . '<span class="text-xs text-slate-500">' . ($stock > 0 ? $stock . ' en stock' : 'Agotado') . '</span></span>' . dinero($p['sale_price'] ?: $p['price'], 'font-bold') . '</li>';
    }

    /** Productos que cumplen la condición (hasta 6) con su foto, stock y precio. */
    public static function productos($db, $where, array $p, $vacio = 'Todavía no tiene productos.')
    {
        $n = (int)$db->selectOne("SELECT COUNT(*) n FROM products WHERE $where", $p)['n'];
        $filas = array_map([self::class, 'producto'], $db->select("SELECT name, image, price, sale_price, stock FROM products WHERE $where ORDER BY featured DESC, id DESC LIMIT 6", $p));
        $mas = $n > 6 ? '<p class="mt-2 text-xs font-bold text-slate-500">y ' . ($n - 6) . ' más</p>' : '';
        return [['titulo' => 'Productos (' . $n . ')', 'icono' => 'package', 'html' => self::lista($filas, $vacio) . $mas]];
    }

    /** Pedidos que cumplen la condición (hasta 5), con total y estado. */
    public static function pedidos($db, $where, array $p, $vacio = 'Todavía no tiene pedidos.')
    {
        $n = (int)$db->selectOne("SELECT COUNT(*) n FROM orders o WHERE $where", $p)['n'];
        $filas = [];
        foreach ($db->select("SELECT o.order_number, o.status, o.total_amount, o.created_at FROM orders o WHERE $where ORDER BY o.created_at DESC, o.id DESC LIMIT 5", $p) as $o) {
            $filas[] = '<li class="flex items-center gap-3 px-3 py-2.5 text-left"><span class="min-w-0 flex-1"><strong class="block font-mono text-xs text-ciruela-900">' . e($o['order_number']) . '</strong><span class="text-xs text-slate-500">'
                . e(date('d/m/Y H:i', strtotime($o['created_at']))) . '</span></span>' . Celda::render('estado:pedido', $o['status']) . dinero($o['total_amount'], 'font-bold') . '</li>';
        }
        return [['titulo' => 'Pedidos (' . $n . ')', 'icono' => 'receipt', 'html' => self::lista($filas, $vacio)]];
    }

    /** Artículos de un pedido. */
    public static function articulos($db, $orderId)
    {
        $filas = [];
        foreach ($db->select('SELECT quantity, product_name, total FROM order_items WHERE order_id = :i ORDER BY id', ['i' => $orderId]) as $i) {
            $filas[] = '<li class="flex justify-between gap-3 px-4 py-2.5 text-left"><span>' . (int)$i['quantity'] . ' × ' . e($i['product_name']) . '</span>' . dinero($i['total'], 'font-bold') . '</li>';
        }
        return ['titulo' => 'Artículos del pedido', 'icono' => 'package', 'html' => self::lista($filas, 'El pedido no tiene artículos.')];
    }

    /** Pagos: el pedido que cubre y lo que se compró. */
    public static function pago($f, $db)
    {
        $o = $db->selectOne('SELECT id, order_number, status, total_amount FROM orders WHERE id = :i', ['i' => $f['order_id']]);
        if (!$o) {
            return [];
        }
        $cab = '<div class="mb-2 flex flex-wrap items-center justify-center gap-2 text-sm"><strong class="font-mono">' . e($o['order_number']) . '</strong>' . Celda::render('estado:pedido', $o['status']) . dinero($o['total_amount'], 'font-bold') . '</div>';
        $a = self::articulos($db, $o['id']);
        $a['html'] = $cab . $a['html'];
        $a['titulo'] = 'Pedido que cubre este pago';
        return [$a];
    }

    /** Reseña: el producto reseñado y cómo le va con las demás opiniones. */
    public static function resena($f, $db)
    {
        $p = $db->selectOne('SELECT name, image, price, sale_price, stock FROM products WHERE id = :i', ['i' => $f['product_id']]);
        $r = $db->selectOne('SELECT COUNT(*) n, ROUND(AVG(rating),1) m FROM reviews WHERE product_id = :i AND approved = 1', ['i' => $f['product_id']]);
        $out = [];
        if (!empty($f['comment'])) {
            $out[] = ['titulo' => 'Comentario', 'icono' => 'message-circle', 'html' => '<blockquote class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">«' . e($f['comment']) . '»</blockquote>'];
        }
        if ($p) {
            $out[] = ['titulo' => 'Producto reseñado', 'icono' => 'package', 'html' => self::lista([self::producto($p)], '')
                . '<p class="mt-2 text-xs font-bold text-slate-500">' . (int)$r['n'] . ' reseñas publicadas · nota media ' . e(str_replace('.', ',', (string)($r['m'] ?? '0'))) . ' de 5</p>'];
        }
        return $out;
    }

    /** Usuario del equipo: acceso por rol y última entrada. */
    public static function usuario($f, $db)
    {
        $mods = [];
        foreach (['pedidos', 'pagos', 'clientes', 'resenas', 'productos', 'categorias', 'marcas', 'zonas', 'mensajes', 'usuarios'] as $s) {
            if (Auth::puede($s, $f['role']) && ($m = Panel::modulo($s))) {
                $mods[] = '<li class="inline-flex items-center gap-1.5 rounded-full bg-violeta-100 px-3 py-1 text-xs font-extrabold text-violeta-800">' . icono($m->icono, 'size-3.5') . e($m->etiqueta) . '</li>';
            }
        }
        $ult = !empty($f['last_login_at']) ? 'Última entrada: ' . date('d/m/Y H:i', strtotime($f['last_login_at'])) : 'Todavía no ha iniciado sesión.';
        return [
            ['titulo' => 'Módulos a los que accede', 'icono' => 'key-round', 'html' => '<ul class="flex flex-wrap justify-center gap-2">' . implode('', $mods) . '</ul>'],
            ['titulo' => 'Actividad', 'icono' => 'clock', 'html' => '<p class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">' . e($ult) . '</p>'],
        ];
    }
}
