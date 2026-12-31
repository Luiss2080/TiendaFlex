<?php /* Cajón del menú en celular: grupos plegables, llamado principal y WhatsApp. Espera $nav_grupos, $catsNav, $enTienda, $usuario y $activo. */
$resumen = 'flex cursor-pointer list-none items-center gap-3 px-4 py-3.5 text-base font-extrabold text-ciruela-900 [&::-webkit-details-marker]:hidden';
$enlace = 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-ciruela-900 transition hover:bg-violeta-50'; ?>
<div id="menu-movil" class="oculto fixed inset-0 z-[100] lg:hidden" role="dialog" aria-modal="true" aria-label="Menú principal">
  <div data-menu-cerrar class="absolute inset-0 bg-ciruela-950/70 backdrop-blur-sm"></div>
  <aside class="animate-cajon absolute inset-y-0 left-0 flex w-[min(88vw,22rem)] flex-col bg-crema shadow-2xl">
    <div class="flex items-center justify-between gap-3 border-b-4 border-naranja-500 bg-ciruela-900 px-4 py-3">
      <?php $oscuro = true; include __DIR__ . '/logo.php'; ?>
      <button type="button" data-menu-cerrar class="inline-flex size-11 items-center justify-center rounded-2xl bg-white/10 text-white hover:bg-white/20" aria-label="Cerrar menú"><?= icono('x', 'size-6') ?></button>
    </div>
    <nav class="flex-1 space-y-2 overflow-y-auto p-3" aria-label="Móvil">
      <a href="<?= View::url('/') ?>" class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-base font-extrabold <?= $activo('/') ? 'bg-ciruela-900 text-white' : 'bg-white text-ciruela-900' ?>"><?= icono('home', 'size-5') ?>Inicio</a>
      <details class="grupo-movil rounded-2xl bg-white" <?= $enTienda ? 'open' : '' ?>>
        <summary class="<?= $resumen ?>"><?= icono('store', 'size-5 text-violeta-600') ?>Tienda<?= icono('chevron-down', 'ml-auto size-5 transition duration-300') ?></summary>
        <ul class="grid gap-0.5 px-2 pb-2">
          <?php foreach ($catsNav as $c): ?>
            <li><a href="<?= View::url('tienda/categoria/' . $c['slug']) ?>" class="<?= $enlace ?>"><?= icono($c['icon'], 'size-5 text-violeta-600') . e($c['name']) ?><span class="ml-auto text-xs text-slate-600"><?= (int)$c['products_count'] ?></span></a></li>
          <?php endforeach; ?>
          <li><a href="<?= View::url('tienda') ?>" class="<?= $enlace ?> text-violeta-700"><?= icono('arrow-right', 'size-5') ?>Ver toda la tienda</a></li>
        </ul>
      </details>
      <a href="<?= View::url('/tienda?oferta=1') ?>" class="flex items-center gap-3 rounded-2xl bg-naranja-100 px-4 py-3.5 text-base font-extrabold text-naranja-600"><?= icono('percent', 'size-5') ?>Ofertas</a>
      <?php foreach ($nav_grupos as $gid => $g): ?>
        <details class="grupo-movil rounded-2xl bg-white">
          <summary class="<?= $resumen ?>"><?= icono($g[1], 'size-5 text-violeta-600') . e($g[0]) . icono('chevron-down', 'ml-auto size-5 transition duration-300') ?></summary>
          <ul class="grid gap-0.5 px-2 pb-2">
            <?php foreach ($g[2] as $i): ?>
              <li><a href="<?= View::url($i[0]) ?>" class="<?= $enlace ?>"><span class="inline-flex size-9 shrink-0 items-center justify-center rounded-lg bg-violeta-100 text-violeta-700"><?= icono($i[3], 'size-4') ?></span><span class="leading-tight"><?= e($i[1]) ?><span class="block text-xs font-medium text-slate-600"><?= e($i[2]) ?></span></span></a></li>
            <?php endforeach; ?>
          </ul>
        </details>
      <?php endforeach; ?>
    </nav>
    <div class="space-y-2 border-t border-ciruela-900/10 bg-white p-3">
      <a href="<?= View::url('/#flex-hora') ?>" class="flex items-center justify-center gap-2 rounded-2xl bg-naranja-500 px-4 py-3.5 text-base font-extrabold text-white shadow-lg shadow-naranja-500/30"><?= icono('clock', 'size-5') ?>Calcular mi envío</a>
      <div class="grid grid-cols-2 gap-2">
        <a href="<?= View::url($usuario ? 'panel' : 'login') ?>" class="flex items-center justify-center gap-2 rounded-2xl border-2 border-ciruela-900 px-3 py-2.5 text-sm font-extrabold text-ciruela-900"><?= icono($usuario ? 'layout-dashboard' : 'log-in', 'size-4') . ($usuario ? 'Mi panel' : 'Personal') ?></a>
        <a href="<?= e($nav_whatsapp) ?>" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 rounded-2xl bg-[#128C4B] px-3 py-2.5 text-sm font-extrabold text-white"><?= icono('whatsapp', 'size-4') ?>WhatsApp</a>
      </div>
    </div>
  </aside>
</div>
