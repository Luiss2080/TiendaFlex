<?php

return [
    'slug' => 'resenas', 'etiqueta' => 'Reseñas', 'titulo' => ['Reseñas de', 'clientes'], 'icono' => 'star', 'color' => 'naranja',
    'texto' => 'Aprueba lo que se publica en las fichas de producto.',
    'tabla' => 'reviews', 'alias' => 'r',
    'from' => 'reviews r JOIN products p ON p.id = r.product_id', 'select' => 'r.*, p.name AS producto, p.image', 'orden' => 'r.created_at DESC, r.id DESC',
    'buscar' => ['r.author', 'r.comment', 'p.name'],
    'tabs' => ['col' => 'r.approved', 'opciones' => [['0', 'En revisión', 'hourglass'], ['1', 'Aprobadas', 'check-circle']]],
    'filtros' => [['name' => 'nota', 'label' => 'Nota', 'col' => 'r.rating', 'opciones' => [['5', '5 estrellas'], ['4', '4 estrellas'], ['3', '3 estrellas'], ['2', '2 estrellas'], ['1', '1 estrella']]]],
    'cifras' => [
        ['label' => 'Reseñas', 'sql' => 'SELECT COUNT(*) v FROM reviews', 'icono' => 'star', 'color' => 'naranja', 'nota' => 'recibidas'],
        ['label' => 'En revisión', 'anillo' => true, 'sql' => 'SELECT COUNT(*) v FROM reviews WHERE approved = 0', 'icono' => 'hourglass', 'color' => 'violeta', 'nota' => 'por aprobar'],
        ['label' => 'Nota media', 'dato' => 'SELECT CONCAT(COUNT(*), \' publicadas\') v FROM reviews WHERE approved = 1', 'sql' => 'SELECT COALESCE(ROUND(AVG(rating),1),0) v FROM reviews WHERE approved = 1', 'icono' => 'trending-up', 'color' => 'turquesa', 'formato' => 'nota', 'nota' => 'de 5'],
        ['label' => 'De 5 estrellas', 'anillo' => true, 'sql' => 'SELECT COUNT(*) v FROM reviews WHERE rating = 5', 'icono' => 'badge-check', 'color' => 'naranja', 'nota' => 'máxima nota'],
    ],
    'columnas' => [
        ['key' => 'author', 'label' => 'Autor', 'icono' => 'user', 'tipo' => 'persona'],
        ['key' => 'producto', 'label' => 'Producto', 'icono' => 'package', 'tipo' => 'texto'],
        ['key' => 'rating', 'label' => 'Nota', 'icono' => 'star', 'tipo' => 'estrellas'],
        ['key' => 'comment', 'label' => 'Comentario', 'icono' => 'message-square', 'tipo' => 'largo'],
        ['key' => 'approved', 'label' => 'Estado', 'icono' => 'check-circle', 'tipo' => 'estado:resena'],
        ['key' => 'created_at', 'label' => 'Fecha', 'icono' => 'calendar', 'tipo' => 'fecha'],
    ],
    'campos' => [
        ['name' => 'comment', 'label' => 'Comentario', 'tipo' => 'textarea', 'req' => true, 'max' => 600],
        ['name' => 'approved', 'label' => 'Aprobada (se publica en la tienda)', 'tipo' => 'checkbox'],
    ],
    'puede' => ['crear' => false],
    'ver' => [
        'titulo' => 'author', 'subtitulo' => 'producto', 'imagen' => 'image', 'cifras' => [['Nota', 'rating', 'estrellas']], 'estados' => [['approved', 'estado:resena']],
        'datos' => [['Fecha', 'created_at', 'fechahora', 'calendar']],
    ],
    'singular' => ['reseña', 'f'],
    'detalle' => fn($f, $db) => Detalle::resena($f, $db),
];
