<?php /* $icono, $titulo, $resalte, $texto, $miga: [[etiqueta, url|null]] */ ?>
<section class="relative overflow-hidden bg-gradient-to-r from-ciruela-900 to-violeta-700 text-white fondo-anillos"><?php $deco = "b"; include __DIR__ . "/deco.php"; ?>
  <div class="mx-auto max-w-7xl px-4 py-10 sm:py-14">
    <nav aria-label="Migas de pan" class="mb-4 flex flex-wrap items-center justify-center gap-1.5 text-xs font-bold text-violeta-100">
      <a href="<?= View::url('/') ?>" class="hover:text-white">Inicio</a>
      <?php foreach ($miga as $m): echo icono('chevron-right', 'size-3.5'); ?>
        <?= $m[1] ? '<a href="' . e($m[1]) . '" class="hover:text-white">' . e($m[0]) . '</a>' : '<span class="text-white">' . e($m[0]) . '</span>' ?>
      <?php endforeach; ?>
    </nav>
    <div class="flex flex-col items-center gap-3 text-center">
      <span class="inline-flex size-14 shrink-0 items-center justify-center rounded-2xl bg-naranja-500 shadow-lg animate-resorte"><?= icono($icono, 'size-7') ?></span>
      <div><h1 class="font-display text-3xl font-extrabold sm:text-4xl"><?= e($titulo) ?> <span class="text-turquesa-400"><?= e($resalte) ?></span></h1>
      <?php if (!empty($texto)): ?><p class="mt-1 text-violeta-100"><?= e($texto) ?></p><?php endif; ?></div>
    </div>
  </div>
</section>
