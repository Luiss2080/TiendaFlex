<?php

return [
    'slug' => 'mensajes', 'etiqueta' => 'Mensajes', 'titulo' => ['Mensajes de', 'contacto'], 'icono' => 'inbox', 'color' => 'turquesa',
    'texto' => 'Consultas que llegan desde el formulario de la web.',
    'tabla' => 'contact_messages', 'alias' => 'm',
    'from' => 'contact_messages m', 'select' => 'm.*', 'orden' => 'm.created_at DESC, m.id DESC',
    'buscar' => ['m.name', 'm.email', 'm.subject', 'm.message'],
    'tabs' => ['col' => 'm.status', 'opciones' => [['nuevo', 'Nuevos', 'mail'], ['leido', 'Leídos', 'eye'], ['respondido', 'Respondidos', 'check-circle']]],
    'cifras' => [
        ['label' => 'Mensajes', 'sql' => 'SELECT COUNT(*) v FROM contact_messages', 'icono' => 'inbox', 'color' => 'turquesa', 'nota' => 'recibidos'],
        ['label' => 'Nuevos', 'anillo' => true, 'sql' => "SELECT COUNT(*) v FROM contact_messages WHERE status = 'nuevo'", 'icono' => 'mail', 'color' => 'naranja', 'nota' => 'sin leer'],
        ['label' => 'Respondidos', 'anillo' => true, 'sql' => "SELECT COUNT(*) v FROM contact_messages WHERE status = 'respondido'", 'icono' => 'check-circle', 'color' => 'violeta', 'nota' => 'atendidos'],
        ['label' => 'Últimos 7 días', 'dato' => 'SELECT CONCAT(COUNT(*), \' en total\') v FROM contact_messages', 'sql' => 'SELECT COUNT(*) v FROM contact_messages WHERE created_at >= (NOW() - INTERVAL 7 DAY)', 'icono' => 'calendar', 'color' => 'turquesa', 'nota' => 'recientes'],
    ],
    'columnas' => [
        ['key' => 'name', 'label' => 'Remitente', 'icono' => 'user', 'tipo' => 'persona', 'sub' => 'email'],
        ['key' => 'subject', 'label' => 'Asunto', 'icono' => 'file-text', 'tipo' => 'texto'],
        ['key' => 'message', 'label' => 'Mensaje', 'icono' => 'message-square', 'tipo' => 'largo'],
        ['key' => 'status', 'label' => 'Estado', 'icono' => 'mail', 'tipo' => 'estado:mensaje'],
        ['key' => 'created_at', 'label' => 'Fecha', 'icono' => 'calendar', 'tipo' => 'fechahora'],
    ],
    'campos' => [['name' => 'status', 'label' => 'Estado', 'tipo' => 'select', 'req' => true, 'opciones' => [['nuevo', 'Nuevo'], ['leido', 'Leído'], ['respondido', 'Respondido']]]],
    'puede' => ['crear' => false],
    'ver' => [
        'titulo' => 'subject', 'subtitulo' => 'name', 'cifras' => [], 'estados' => [['status', 'estado:mensaje']],
        'datos' => [['Mensaje', 'message', 'texto', 'message-square'], ['Correo', 'email', 'texto', 'mail'], ['Teléfono', 'phone', 'tel', 'phone'], ['Recibido', 'created_at', 'fechahora', 'calendar']],
    ],
    'singular' => ['mensaje', 'm'],
];
