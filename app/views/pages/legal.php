<?php $icono = $doc['icono']; $titulo = $doc['titulo']; $resalte = 'de TiendaFlex'; $texto = 'Texto de ejemplo para esta tienda de demostración'; $miga = [[$doc['titulo'], null]]; include __DIR__ . '/../partials/cabecera_pagina.php'; ?>
<section class="relative overflow-hidden fondo-puntos py-14">
  <?php $deco = 'a'; include __DIR__ . '/../partials/deco.php'; ?>
  <div class="relative z-10 mx-auto max-w-3xl space-y-4 px-4 text-center">
    <?php foreach ($doc['secciones'] as $s): ?>
      <article class="revelar rounded-3xl border-2 border-ciruela-900/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
        <span class="mx-auto inline-flex size-12 items-center justify-center rounded-2xl bg-violeta-600 text-white"><?= icono($icono, 'size-6') ?></span>
        <h2 class="mt-3 font-display text-xl font-extrabold text-ciruela-900"><?= e($s[0]) ?></h2>
        <p class="mt-2 text-slate-600"><?= e($s[1]) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
