<?php /* $icono, $titulo, $resalte, $texto, $miga: [[etiqueta, url|null]] */
$tonos = ['shopping-cart' => 'from-naranja-600 to-ciruela-900', 'credit-card' => 'from-turquesa-700 to-ciruela-900', 'route' => 'from-turquesa-700 to-ciruela-950', 'mail' => 'from-naranja-600 to-ciruela-950'];
$resaltes = ['shopping-cart' => 'text-turquesa-100', 'mail' => 'text-turquesa-100']; ?>
<section class="relative overflow-hidden bg-gradient-to-br <?= $tonos[$icono] ?? 'from-ciruela-900 to-violeta-700' ?> text-white fondo-anillos"><?php $deco = "b"; include __DIR__ . "/deco.php"; ?>
  <div class="patron-vivo pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
  <svg class="pointer-events-none absolute bottom-6 left-[6%] hidden size-36 animate-flotar lg:block" aria-hidden="true"><use href="#flexi"/></svg>
  <div class="absolute right-[4%] top-0 hidden lg:block"><?php include __DIR__ . '/../panel/ilustracion.php'; ?></div>
  <div class="relative mx-auto max-w-3xl px-4 py-10 sm:py-14">
    <nav aria-label="Migas de pan" class="mb-4 flex flex-wrap items-center justify-center gap-1.5 text-xs font-bold text-white/80">
      <a href="<?= View::url('/') ?>" class="hover:text-white">Inicio</a>
      <?php foreach ($miga as $m): echo icono('chevron-right', 'size-3.5'); ?>
        <?= $m[1] ? '<a href="' . e($m[1]) . '" class="hover:text-white">' . e($m[0]) . '</a>' : '<span class="rounded-full bg-white/20 px-2.5 py-0.5 text-white">' . e($m[0]) . '</span>' ?>
      <?php endforeach; ?>
    </nav>
    <div class="flex flex-col items-center gap-3 text-center">
      <span class="inline-flex size-14 shrink-0 items-center justify-center rounded-2xl bg-white text-ciruela-900 shadow-lg animate-resorte"><?= icono($icono, 'size-7') ?></span>
      <div class="animate-entrar"><h1 class="font-display text-3xl font-extrabold sm:text-5xl"><?= e($titulo) ?> <span class="<?= $resaltes[$icono] ?? 'text-turquesa-400' ?>"><?= e($resalte) ?></span></h1>
      <?php if (!empty($texto)): ?><p class="mt-2 text-white/85"><?= e($texto) ?></p><?php endif; ?></div>
    </div>
  </div>
</section>
