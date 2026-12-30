<?php include __DIR__ . '/head.php'; ?>
<body class="min-h-screen bg-ciruela-950 antialiased">
  <?php include __DIR__ . '/../partials/flexi.php'; ?>
  <?= $content ?>
  <script src="<?= View::asset('js/sitio.js') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . '/public/js/sitio.js') ?>" defer></script>
</body>
</html>
