<?php
foreach (['hero', 'cinta', 'categorias', 'cifras', 'flexhora', 'destacados', 'ofertas', 'marcas', 'pasos', 'resenas', 'preguntas', 'cierre'] as $parte) {
    include __DIR__ . "/$parte.php";
}
