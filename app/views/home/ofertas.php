<?php if ($ofertas): ?>
<section class="bg-naranja-500 py-20" id="ofertas">
  <div class="mx-auto max-w-7xl px-4">
    <div class="revelar mx-auto mb-10 max-w-2xl text-center text-ciruela-950">
      <span class="inline-flex items-center gap-1.5 rounded-full bg-ciruela-900 px-3.5 py-1 text-xs font-extrabold uppercase tracking-widest text-naranja-400"><?= icono('flame', 'size-3.5') ?>Ofertas de la semana</span>
      <h2 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">Precios que se <span class="text-white">doblan</span> a tu favor</h2>
      <p class="mt-3 font-medium">Hasta <?= max(array_map('Product::discountPercent', $ofertas)) ?>% de descuento mientras dure el stock.</p>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($ofertas as $p) { include __DIR__ . '/../partials/producto_card.php'; } ?>
    </div>
  </div>
</section>
<?php endif; ?>
