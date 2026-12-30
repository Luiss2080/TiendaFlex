<?php
foreach (['hero', 'cinta', 'categorias', 'flexhora', 'destacados', 'ofertas', 'pasos', 'resenas', 'preguntas', 'cierre'] as $parte) {
    include __DIR__ . "/$parte.php";
}
