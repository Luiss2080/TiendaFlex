<?php
$pu = View::url('panel');
include __DIR__ . '/../layouts/head.php';
?>
<body class="min-h-screen bg-[#f6f3fb] text-tinta antialiased" data-url="<?= e(View::url('/')) ?>">
  <?php include __DIR__ . '/../partials/flexi.php'; ?>
  <a href="#panel-contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[100] focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:font-bold">Saltar al contenido</a>
  <div data-velo class="oculto fixed inset-0 z-40 bg-ciruela-950/60 backdrop-blur-sm lg:hidden"></div>
  <?php include __DIR__ . '/menu.php'; ?>
  <div class="panel-envoltura transition-[padding] duration-300 lg:pl-72">
    <?php include __DIR__ . '/barra.php'; ?>
    <main id="panel-contenido" class="mx-auto max-w-[1500px] px-4 py-6 sm:px-6"><?= $content ?></main>
  </div>

  <div id="paleta" class="oculto fixed inset-0 z-[120] flex items-start justify-center bg-ciruela-950/60 px-4 pt-[12vh] backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Buscador del panel">
    <div class="w-full max-w-xl overflow-hidden rounded-3xl bg-white shadow-2xl">
      <div class="flex items-center gap-3 border-b border-slate-100 px-5"><?= icono('search', 'size-5 text-violeta-600') ?>
        <input id="paleta-q" type="search" autocomplete="off" placeholder="Busca módulos, productos, pedidos o clientes…" class="w-full bg-transparent py-4 text-base font-semibold outline-none" aria-label="Buscar en el panel">
        <kbd class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-bold text-slate-500">Esc</kbd></div>
      <ul id="paleta-lista" class="max-h-[50vh] overflow-auto p-2"></ul>
    </div>
  </div>
  <div id="modales"></div>
  <div id="toasts" class="pointer-events-none fixed bottom-5 right-5 z-[150] flex flex-col items-end gap-2" aria-live="polite"></div>
  <script>window.TF = {url: <?= json_encode(View::url('/')) ?>, csrf: <?= json_encode(View::csrf()) ?>};
  window.ICONOS = <?= json_encode(array_combine($n = ['eye','pencil','trash-2','x','plus','check-circle','circle-alert','search','chevron-right','alert-triangle','link','panel-left-close','panel-left','refresh-cw','receipt','credit-card','users','package','tags','badge-check','map-pin','star','inbox','key-round','shirt','footprints','watch','cooking-pot','headphones','tag','gift','user','layout-dashboard'], array_map(fn($i) => icono($i, 'size-5'), $n))) ?>;</script>
  <script src="<?= View::asset('js/sitio.js') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . '/public/js/sitio.js') ?>" defer></script>
  <script src="<?= View::asset('js/panel.js') ?>?v=<?= @filemtime(dirname(__DIR__, 3) . '/public/js/panel.js') ?>" defer></script>
</body>
</html>
