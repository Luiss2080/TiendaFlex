<?php
// Exporta slug, forma y color de cada producto para el generador de ilustraciones.
$d = require __DIR__ . '/../database/datos_catalogo.php';
echo json_encode(array_map(fn($p) => [$p[0], $p[10], $p[11]], $d['productos']));
