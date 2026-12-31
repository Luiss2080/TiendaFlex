<?php $mod = $m ?? null; ?>
<header class="whitespace-nowrap sticky top-0 z-30 border-t-4 border-naranja-500 bg-white/90 shadow-sm backdrop-blur-md">
  <div class="flex items-center gap-3 px-4 py-3 sm:px-6">
    <button type="button" data-menu-panel class="inline-flex size-11 items-center justify-center rounded-2xl bg-violeta-50 text-ciruela-900 lg:hidden" aria-label="Abrir menú"><?= icono('menu', 'size-6') ?></button>
    <div class="hidden items-center gap-3 xl:flex">
      <span class="inline-flex size-11 items-center justify-center rounded-2xl bg-gradient-to-br from-violeta-600 to-ciruela-800 text-white shadow-md"><?= icono($mod ? $mod->icono : 'layout-dashboard', 'size-6') ?></span>
      <p class="leading-tight"><span class="flex items-center gap-2 font-display text-base font-extrabold text-ciruela-900">Panel de control<span class="rounded-full bg-turquesa-100 px-2.5 py-0.5 text-[0.65rem] font-extrabold uppercase tracking-wider text-turquesa-700"><?= e($mod ? $mod->etiqueta : 'Resumen') ?></span></span><span class="hidden text-xs text-slate-500 2xl:block">Centro de control de la tienda</span></p>
    </div>
    <button type="button" data-paleta-abrir class="flex h-11 min-w-0 flex-1 items-center gap-2 rounded-2xl bg-violeta-50 px-3 text-left text-sm font-semibold text-slate-500 transition hover:bg-violeta-100 md:min-w-[11.5rem] md:max-w-[11.5rem] 2xl:max-w-sm" aria-label="Abrir buscador (Ctrl K)">
      <?= icono('search', 'size-5 shrink-0 text-violeta-600') ?><span class="min-w-0 flex-1 truncate">Buscar<span class="md:hidden 2xl:inline"> módulo</span>…</span><kbd class="hidden rounded-lg bg-white px-2 py-0.5 text-xs font-extrabold text-slate-500 shadow-sm sm:block">Ctrl K</kbd>
    </button>
    <nav class="ml-auto hidden items-center gap-2 md:flex" aria-label="Accesos rápidos">
      <a href="<?= View::url('/') ?>" target="_blank" rel="noopener" title="Ver tienda" aria-label="Ver tienda" class="inline-flex h-11 items-center gap-2 rounded-2xl border-2 border-ciruela-900/15 px-4 text-sm font-extrabold transition hover:bg-violeta-50"><?= icono('store', 'size-4') ?><span class="hidden 2xl:inline">Ver tienda</span></a>
      <?php if (Auth::puede('clientes')): ?><a href="<?= View::url('panel/m/clientes') ?>" class="hidden h-11 items-center gap-2 rounded-2xl border-2 border-ciruela-900/15 px-4 text-sm font-extrabold transition hover:bg-violeta-50 2xl:inline-flex"><?= icono('users', 'size-4') ?>Buscar cliente</a><?php endif; ?>
      <?php if (Auth::puede('pedidos')): ?><a href="<?= View::url('panel/m/pedidos?tab=pendiente') ?>" class="inline-flex h-11 items-center gap-2 rounded-2xl bg-naranja-500 px-4 text-sm font-extrabold text-white transition hover:bg-naranja-600"><?= icono('hourglass', 'size-4') ?>Pendientes</a><?php endif; ?>
      <?php if (Auth::puede('productos')): ?><a href="<?= View::url('panel/m/productos?nuevo=1') ?>" class="inline-flex h-11 items-center gap-2 rounded-2xl bg-ciruela-900 px-4 text-sm font-extrabold text-white shadow-md transition hover:bg-violeta-600"><?= icono('plus', 'size-4') ?>Nuevo producto</a><?php endif; ?>
      <p class="rounded-2xl border border-slate-200 px-4 py-1.5 text-right text-xs leading-tight"><strong id="reloj-hora" class="block font-display text-base font-extrabold text-ciruela-900">--:--</strong><span id="reloj-fecha" class="text-slate-500"></span></p>
    </nav>
  </div>
</header>
