<header class="sticky top-0 z-30 border-t-4 border-naranja-500 bg-white/90 shadow-sm backdrop-blur-md">
  <div class="flex items-center gap-3 px-4 py-3 sm:px-6">
    <button type="button" data-menu-panel class="inline-flex size-11 items-center justify-center rounded-2xl bg-violeta-50 text-ciruela-900 lg:hidden" aria-label="Abrir menú"><?= icono('menu', 'size-6') ?></button>
    <button type="button" data-paleta-abrir class="flex h-11 min-w-0 flex-1 items-center gap-3 rounded-2xl bg-violeta-50 px-4 text-left text-sm font-semibold text-slate-500 transition hover:bg-violeta-100 sm:max-w-md" aria-label="Abrir buscador (Ctrl K)">
      <?= icono('search', 'size-5 shrink-0 text-violeta-600') ?><span class="min-w-0 flex-1 truncate">Buscar en el panel…</span><kbd class="hidden rounded-lg bg-white px-2 py-0.5 text-xs font-extrabold text-slate-500 shadow-sm sm:block">Ctrl K</kbd>
    </button>
    <nav class="ml-auto hidden items-center gap-2 md:flex" aria-label="Accesos rápidos">
      <a href="<?= View::url('/') ?>" target="_blank" rel="noopener" class="inline-flex h-11 items-center gap-2 rounded-2xl border-2 border-ciruela-900/15 px-4 text-sm font-extrabold hover:bg-violeta-50"><?= icono('store', 'size-4') ?>Ver tienda</a>
      <?php if (Auth::puede('pedidos')): ?><a href="<?= View::url('panel/m/pedidos?tab=pendiente') ?>" class="inline-flex h-11 items-center gap-2 rounded-2xl bg-naranja-500 px-4 text-sm font-extrabold text-white hover:bg-naranja-600"><?= icono('hourglass', 'size-4') ?>Pendientes</a><?php endif; ?>
      <p class="hidden pl-2 text-right text-xs leading-tight xl:block"><strong id="reloj-hora" class="block font-display text-base font-extrabold text-ciruela-900">--:--</strong><span id="reloj-fecha" class="text-slate-500"></span></p>
    </nav>
  </div>
</header>
