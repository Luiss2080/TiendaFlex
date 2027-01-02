<?php
include __DIR__ . '/head.php';
$ruta = '/' . trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$ruta = substr($ruta, strlen(View::base())) ?: '/';
?>
<body class="min-h-screen bg-crema text-tinta antialiased" data-url="<?= e(View::url('/')) ?>">
  <?php include __DIR__ . '/../partials/flexi.php'; ?>
  <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[100] focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:font-bold">Saltar al contenido</a>
  <?php $catsNav = (new Category())->activeWithCount(); $marcasNav = Database::getInstance()->select('SELECT name FROM brands WHERE active = 1 ORDER BY name LIMIT 6'); include __DIR__ . "/cabecera.php"; ?>

  <?php foreach (['success' => 'bg-emerald-600', 'error' => 'bg-rose-600', 'warning' => 'bg-amber-600'] as $tipo => $color): ?>
    <?php if (Session::hasFlash($tipo)): ?>
      <div role="status" data-flash class="fixed inset-x-3 top-24 z-[80] mx-auto flex max-w-xl items-center gap-3 rounded-2xl <?= $color ?> px-5 py-3.5 text-sm font-bold text-white shadow-2xl animate-entrar">
        <?= icono($tipo === 'success' ? 'check-circle' : 'circle-alert', 'size-5 shrink-0') ?><span><?= e(Session::flash($tipo)) ?></span>
        <button type="button" data-cerrar-flash class="ml-auto rounded-lg p-1 hover:bg-white/20" aria-label="Cerrar aviso"><?= icono('x', 'size-4') ?></button>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>

  <main id="contenido"><?= $content ?></main>

  <?php include __DIR__ . '/pie.php'; ?>
  <?php include __DIR__ . '/../partials/cookies.php'; ?>
  <?php include __DIR__ . '/../partials/chat.php'; ?>
  <div id="toasts" class="pointer-events-none fixed bottom-24 left-1/2 z-[95] flex -translate-x-1/2 flex-col items-center gap-2" aria-live="polite"></div>
  <script>window.TF = {url: <?= json_encode(View::url('/')) ?>, csrf: <?= json_encode(View::csrf()) ?>, whatsapp: <?= json_encode(whatsapp_url('Hola TiendaFlex, quisiera ayuda con mi compra.')) ?>};</script>
  <script src="<?= View::asset('js/sitio.js') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . '/public/js/sitio.js') ?>" defer></script>
  <script src="<?= View::asset('js/chat.js') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . '/public/js/chat.js') ?>" defer></script>
  <script src="<?= View::asset('js/navegacion.js') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . "/public/js/navegacion.js") ?>" defer></script>
  <script src="<?= View::asset('js/pie.js') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . "/public/js/pie.js") ?>" defer></script>
  <script src="<?= View::asset('js/extra.js') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . '/public/js/extra.js') ?>" defer></script>
</body>
</html>
