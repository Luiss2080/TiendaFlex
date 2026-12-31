<?php /* $miga, $icono, $t1, $t2, $texto, $acciones (html) */ ?>
<section class="relative overflow-hidden rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
  <svg class="pointer-events-none absolute -right-4 top-0 h-full w-1/2 text-violeta-100" viewBox="0 0 400 200" preserveAspectRatio="none" aria-hidden="true"><path d="M0 200C80 60 160 180 240 90S360 20 400 60V200z" fill="currentColor"/><path d="M80 200C150 120 230 190 300 130S380 90 400 110V200z" fill="#ccfbf1" opacity=".8"/></svg>
  <div class="relative">
    <nav aria-label="Migas de pan" class="mb-3 flex flex-wrap items-center gap-1.5 text-xs font-bold text-slate-500"><a href="<?= $pu ?>" class="hover:text-violeta-700">Panel</a><?php foreach ($miga as $mg): echo icono('chevron-right', 'size-3.5'); ?><span class="<?= $mg === end($miga) ? 'text-violeta-700' : '' ?>"><?= e($mg) ?></span><?php endforeach; ?></nav>
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div class="flex flex-1 items-center gap-4">
        <span class="inline-flex size-16 shrink-0 animate-entrar items-center justify-center rounded-3xl bg-gradient-to-br from-violeta-600 to-ciruela-800 text-white shadow-lg shadow-violeta-600/30"><?= icono($icono, 'size-8') ?></span>
        <div class="flex-1 text-center"><?php if (!empty($ante)): ?><p class="text-xs font-extrabold uppercase tracking-widest text-turquesa-700"><?= e($ante) ?></p><?php endif; ?><h1 class="font-display text-2xl font-extrabold text-ciruela-900 sm:text-3xl"><?= e($t1) ?> <span class="text-violeta-600"><?= e($t2) ?></span></h1><p class="mx-auto mt-0.5 max-w-xl text-sm text-slate-600"><?= e($texto) ?></p></div>
      </div>
      <div class="flex flex-wrap gap-2"><?= $acciones ?? '' ?></div>
    </div>
  </div>
</section>
