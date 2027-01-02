<?php /* $miga, $icono, $t1, $t2, $texto, $acciones (html), $ante, $color, $vivas: [[etiqueta, valor ya escapado]] */
$fondo = ['violeta' => 'from-violeta-600 via-violeta-700 to-ciruela-950', 'naranja' => 'from-naranja-500 via-naranja-600 to-ciruela-900', 'turquesa' => 'from-turquesa-600 via-turquesa-700 to-ciruela-900'][$color ?? 'violeta'] ?? 'from-violeta-600 to-ciruela-950'; ?>
<section class="panel-hero relative overflow-hidden rounded-[2rem] bg-gradient-to-br <?= $fondo ?> p-5 text-white shadow-xl sm:p-7">
  <div class="patron-vivo pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <svg class="pointer-events-none absolute inset-x-0 bottom-0 h-10 w-full" viewBox="0 0 400 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40V26c40-18 70 8 120 2s90-26 150-12 80 10 130-6v30z" fill="#fff" opacity=".1"/></svg>
  <div class="relative flex items-center gap-6">
    <div class="min-w-0 flex-1">
      <nav aria-label="Migas de pan" class="mb-3 flex flex-wrap items-center justify-center gap-1.5 text-xs font-bold text-white/75 sm:justify-start"><a href="<?= $pu ?>" class="inline-flex items-center gap-1 hover:text-white"><?= icono('layout-dashboard', 'size-3.5') ?>Panel</a><?php foreach ($miga as $mg): echo icono('chevron-right', 'size-3.5'); ?><span class="<?= $mg === end($miga) ? 'rounded-full bg-white/20 px-2.5 py-0.5 text-white' : '' ?>"><?= e($mg) ?></span><?php endforeach; ?></nav>
      <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">
        <span class="inline-flex size-16 shrink-0 animate-entrar items-center justify-center rounded-3xl bg-white text-ciruela-900 shadow-lg ring-4 ring-white/25"><?= icono($icono, 'size-8') ?></span>
        <div class="min-w-0"><?php if (!empty($ante)): ?><p class="text-xs font-extrabold uppercase tracking-widest text-white/75"><?= e($ante) ?></p><?php endif; ?><h1 class="font-display text-2xl font-extrabold leading-tight sm:text-4xl"><?= e($t1) ?> <span class="<?= ($color ?? '') === 'naranja' ? 'text-turquesa-100' : 'text-naranja-400' ?>"><?= e($t2) ?></span></h1><p class="mt-1 max-w-xl text-sm text-white/85"><?= e($texto) ?></p></div>
      </div>
      <?php if (!empty($vivas)): ?><dl class="mt-4 flex flex-wrap justify-center gap-2 sm:justify-start"><?php foreach ($vivas as $i => $v): ?><div class="animate-entrar flex items-center gap-2 rounded-2xl bg-white/15 px-3 py-1.5 ring-1 ring-white/20 backdrop-blur" style="animation-delay:<?= $i * 90 ?>ms"><span class="size-2 rounded-full <?= ['bg-turquesa-400', 'bg-naranja-400', 'bg-violeta-100'][$i % 3] ?>" aria-hidden="true"></span><dt class="text-xs font-bold text-white/80"><?= e($v[0]) ?></dt><dd class="whitespace-nowrap font-display text-sm font-extrabold"><?= $v[1] ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
      <?php if (!empty($acciones)): ?><div class="mt-4 flex flex-wrap justify-center gap-2 sm:justify-start"><?= $acciones ?></div><?php endif; ?>
    </div>
    <?php include __DIR__ . '/ilustracion.php'; ?>
  </div>
</section>
