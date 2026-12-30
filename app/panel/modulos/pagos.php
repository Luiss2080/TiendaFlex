<?php

return [
    'slug' => 'pagos', 'etiqueta' => 'Pagos', 'titulo' => ['Pagos', 'simulados'], 'icono' => 'credit-card', 'color' => 'turquesa',
    'texto' => 'Registro de cobros de demostración: ningún monto es dinero real.',
    'tabla' => 'payments', 'alias' => 'pa',
    'from' => 'payments pa JOIN orders o ON o.id = pa.order_id',
    'select' => 'pa.*, o.order_number, o.customer_name, o.customer_phone', 'orden' => 'pa.created_at DESC, pa.id DESC',
    'buscar' => ['pa.reference', 'o.order_number', 'o.customer_name'],
    'tabs' => ['col' => 'pa.status', 'opciones' => [['completado', 'Completados', 'badge-check'], ['pendiente', 'Pendientes', 'hourglass'], ['reembolsado', 'Reembolsados', 'undo-2'], ['fallido', 'Fallidos', 'circle-alert']]],
    'filtros' => [['name' => 'metodo', 'label' => 'Método', 'col' => 'pa.method', 'opciones' => [['qr_simulado', 'QR simulado'], ['tarjeta_simulada', 'Tarjeta simulada'], ['contra_entrega', 'Contra entrega']]]],
    'cifras' => [
        ['label' => 'Cobros', 'sql' => 'SELECT COUNT(*) v FROM payments', 'icono' => 'credit-card', 'color' => 'turquesa', 'nota' => 'registrados'],
        ['label' => 'Completados', 'anillo' => true, 'de' => 'SELECT COALESCE(SUM(amount),0) v FROM payments', 'sql' => "SELECT COALESCE(SUM(amount),0) v FROM payments WHERE status = 'completado'", 'icono' => 'badge-check', 'color' => 'violeta', 'formato' => 'dinero', 'nota' => 'simulado'],
        ['label' => 'Pendientes', 'anillo' => true, 'de' => 'SELECT COALESCE(SUM(amount),0) v FROM payments', 'sql' => "SELECT COALESCE(SUM(amount),0) v FROM payments WHERE status = 'pendiente'", 'icono' => 'hourglass', 'color' => 'naranja', 'formato' => 'dinero', 'nota' => 'por cobrar'],
        ['label' => 'Reembolsados', 'anillo' => true, 'de' => 'SELECT COALESCE(SUM(amount),0) v FROM payments', 'sql' => "SELECT COALESCE(SUM(amount),0) v FROM payments WHERE status = 'reembolsado'", 'icono' => 'undo-2', 'color' => 'turquesa', 'formato' => 'dinero', 'nota' => 'devueltos'],
    ],
    'columnas' => [
        ['key' => 'reference', 'label' => 'Referencia', 'icono' => 'hash', 'tipo' => 'codigo'],
        ['key' => 'order_number', 'label' => 'Pedido', 'icono' => 'receipt', 'tipo' => 'codigo'],
        ['key' => 'customer_name', 'label' => 'Cliente', 'icono' => 'user', 'tipo' => 'persona', 'sub' => 'customer_phone'],
        ['key' => 'method', 'label' => 'Método', 'icono' => 'wallet', 'tipo' => 'estado:metodo'],
        ['key' => 'amount', 'label' => 'Monto', 'icono' => 'banknote', 'tipo' => 'dinero'],
        ['key' => 'status', 'label' => 'Estado', 'icono' => 'badge-check', 'tipo' => 'estado:pago'],
        ['key' => 'created_at', 'label' => 'Fecha', 'icono' => 'calendar', 'tipo' => 'fechahora'],
    ],
    'campos' => [['name' => 'status', 'label' => 'Estado del pago', 'tipo' => 'select', 'req' => true, 'opciones' => [['completado', 'Completado'], ['pendiente', 'Pendiente'], ['fallido', 'Fallido'], ['reembolsado', 'Reembolsado']]]],
    'puede' => ['crear' => false, 'borrar' => false],
    'ver' => [
        'titulo' => 'reference', 'subtitulo' => 'customer_name', 'cifras' => [['Monto', 'amount', 'dinero']],
        'estados' => [['status', 'estado:pago'], ['method', 'estado:metodo']],
        'datos' => [['Pedido', 'order_number', 'codigo', 'receipt'], ['Teléfono', 'customer_phone', 'tel', 'phone'], ['Fecha', 'created_at', 'fechahora', 'calendar']],
    ],
    'singular' => ['pago', 'm'],
    'detalle' => fn($f, $db) => Detalle::pago($f, $db),
];
