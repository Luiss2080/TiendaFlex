<?php

return [
    'slug' => 'pedidos', 'etiqueta' => 'Pedidos', 'titulo' => ['Gestión de', 'pedidos'], 'icono' => 'receipt', 'color' => 'violeta',
    'texto' => 'Sigue cada compra desde que llega hasta que se entrega.',
    'tabla' => 'orders', 'alias' => 'o',
    'from' => 'orders o LEFT JOIN shipping_zones z ON z.id = o.zone_id',
    'select' => 'o.*, z.name AS zona', 'orden' => 'o.created_at DESC, o.id DESC',
    'buscar' => ['o.order_number', 'o.customer_name', 'o.customer_phone'],
    'tabs' => ['col' => 'o.status', 'opciones' => [['pendiente', 'Pendientes', 'hourglass'], ['preparando', 'Preparando', 'package'], ['en_camino', 'En camino', 'truck'], ['entregado', 'Entregados', 'package-check'], ['cancelado', 'Cancelados', 'x']]],
    'filtros' => [
        ['name' => 'pago', 'label' => 'Pago', 'col' => 'o.payment_status', 'opciones' => [['pendiente', 'Pendiente'], ['pagado', 'Pagado'], ['reembolsado', 'Reembolsado'], ['fallido', 'Fallido']]],
        ['name' => 'zona', 'label' => 'Zona', 'col' => 'o.zone_id', 'opciones' => 'SELECT id, name FROM shipping_zones ORDER BY ring, name'],
    ],
    'cifras' => [
        ['label' => 'Pedidos', 'sql' => 'SELECT COUNT(*) v FROM orders', 'icono' => 'receipt', 'color' => 'violeta', 'nota' => 'registrados'],
        ['label' => 'Por entregar', 'anillo' => true, 'sql' => "SELECT COUNT(*) v FROM orders WHERE status IN ('pendiente','preparando','en_camino')", 'icono' => 'truck', 'color' => 'naranja', 'nota' => 'en curso'],
        ['label' => 'Ventas cobradas', 'dato' => 'SELECT CONCAT(COUNT(*), \' pedidos pagados\') v FROM orders WHERE payment_status = \'pagado\'', 'sql' => "SELECT COALESCE(SUM(total_amount),0) v FROM orders WHERE payment_status = 'pagado'", 'icono' => 'banknote', 'color' => 'turquesa', 'formato' => 'dinero', 'nota' => 'pagos simulados'],
        ['label' => 'Ticket medio', 'dato' => 'SELECT CONCAT(\'Mayor: Bs \', FORMAT(COALESCE(MAX(total_amount),0), 2, \'es_ES\')) v FROM orders WHERE status <> \'cancelado\'', 'sql' => "SELECT COALESCE(AVG(total_amount),0) v FROM orders WHERE status <> 'cancelado'", 'icono' => 'trending-up', 'color' => 'violeta', 'formato' => 'dinero', 'nota' => 'por pedido'],
    ],
    'columnas' => [
        ['key' => 'order_number', 'label' => 'Pedido', 'icono' => 'hash', 'tipo' => 'codigo'],
        ['key' => 'customer_name', 'label' => 'Cliente', 'icono' => 'user', 'tipo' => 'persona', 'sub' => 'customer_phone'],
        ['key' => 'zona', 'label' => 'Zona', 'icono' => 'map-pin', 'tipo' => 'texto'],
        ['key' => 'total_amount', 'label' => 'Total', 'icono' => 'banknote', 'tipo' => 'dinero'],
        ['key' => 'payment_status', 'label' => 'Pago', 'icono' => 'credit-card', 'tipo' => 'estado:pago'],
        ['key' => 'status', 'label' => 'Estado', 'icono' => 'truck', 'tipo' => 'estado:pedido'],
        ['key' => 'created_at', 'label' => 'Fecha', 'icono' => 'calendar', 'tipo' => 'fechahora'],
    ],
    'campos' => [
        ['name' => 'status', 'label' => 'Estado del pedido', 'tipo' => 'select', 'req' => true, 'opciones' => [['pendiente', 'Pendiente'], ['preparando', 'Preparando'], ['en_camino', 'En camino'], ['entregado', 'Entregado'], ['cancelado', 'Cancelado']]],
        ['name' => 'payment_status', 'label' => 'Estado del pago (simulado)', 'tipo' => 'select', 'req' => true, 'opciones' => [['pendiente', 'Pendiente'], ['pagado', 'Pagado'], ['fallido', 'Fallido'], ['reembolsado', 'Reembolsado']]],
        ['name' => 'notes', 'label' => 'Notas internas', 'tipo' => 'textarea', 'max' => 255],
    ],
    'puede' => ['crear' => false, 'borrar' => false],
    'ver' => [
        'titulo' => 'order_number', 'subtitulo' => 'customer_name', 'imagen' => null,
        'cifras' => [['Total', 'total_amount', 'dinero'], ['Envío', 'shipping_amount', 'dinero']],
        'estados' => [['status', 'estado:pedido'], ['payment_status', 'estado:pago'], ['payment_method', 'estado:metodo']],
        'datos' => [['Teléfono', 'customer_phone', 'tel', 'phone'], ['Correo', 'customer_email', 'texto', 'mail'], ['Zona de entrega', 'zona', 'texto', 'map-pin'], ['Dirección', 'address', 'texto', 'navigation'], ['Fecha', 'created_at', 'fechahora', 'calendar'], ['Notas', 'notes', 'texto', 'file-text']],
    ],
    'detalle' => function ($f, $db) {
        $it = $db->select('SELECT * FROM order_items WHERE order_id = :i ORDER BY id', ['i' => $f['id']]);
        $h = '<ul class="divide-y divide-slate-100 rounded-2xl bg-slate-50 text-sm">';
        foreach ($it as $i) {
            $h .= '<li class="flex justify-between gap-3 px-4 py-2.5"><span>' . (int)$i['quantity'] . ' × ' . e($i['product_name']) . '</span>' . dinero($i['total'], 'font-bold') . '</li>';
        }
        return [['titulo' => 'Artículos del pedido', 'icono' => 'package', 'html' => $h . '</ul>']];
    },
    'singular' => ['pedido', 'm'],
];
