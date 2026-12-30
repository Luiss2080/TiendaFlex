<?php /* Cabecera HTML común a todas las páginas. */ ?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'TiendaFlex') ?></title>
  <meta name="description" content="<?= e($meta_description ?? 'TiendaFlex: tienda en línea de ejemplo de Santa Cruz de la Sierra con entrega flex por anillos.') ?>">
  <meta name="csrf-token" content="<?= e(View::csrf()) ?>">
  <meta name="theme-color" content="#2e1065">
  <link rel="icon" type="image/svg+xml" href="<?= View::asset('img/favicon.svg') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Sora:wght@600;700;800&display=swap">
  <link rel="stylesheet" href="<?= View::asset('css/app.css') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . '/public/css/app.css') ?>">
  <script>document.documentElement.classList.add('js');</script>
</head>
