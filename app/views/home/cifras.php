<?php /* Banda de cifras con cuenta animada y sellos de confianza. */
$datos = [[count($zonas), 'zonas de entrega', 'map-pin', ''], [array_sum(array_column($categorias, 'products_count')), 'productos en stock', 'package', ''], [$entregados, 'pedidos entregados de ejemplo', 'package-check', ''], [60, 'minutos desde el centro', 'clock', '']]; ?>
<section class="relative overflow-hidden bg-ciruela-900 py-14 text-white fondo-cuadricula" aria-label="TiendaFlex en cifras">
  <?php $deco = 'b'; include __DIR__ . '/../partials/deco.php'; ?>
  <div class="relative z-10 mx-auto max-w-7xl px-4 text-center">
    <h2 class="sr-only">TiendaFlex en cifras</h2>
    <dl class="grid grid-cols-2 gap-5 lg:grid-cols-4">
      <?php foreach ($datos as $d): ?>
        <div class="revelar group rounded-3xl bg-white/10 p-6 ring-1 ring-white/20 backdrop-blur transition hover:-translate-y-1.5 hover:bg-white/15">
          <span class="mx-auto inline-flex size-14 items-center justify-center rounded-2xl bg-naranja-500 text-white shadow-lg transition group-hover:animate-resorte"><?= icono($d[2], 'size-7') ?></span>
          <dd class="mt-3 font-display text-4xl font-extrabold"><span data-cuenta="<?= (int)$d[0] ?>">0</span><?= $d[3] ?></dd>
          <dt class="mt-1 text-sm font-semibold text-violeta-100"><?= e($d[1]) ?></dt>
        </div>
      <?php endforeach; ?>
    </dl>
    <ul class="mt-8 flex flex-wrap items-center justify-center gap-3 text-sm font-bold">
      <?php foreach ([['shield-check', 'Compra protegida'], ['rotate-ccw', 'Cambios en 7 días'], ['badge-check', 'Pagos simulados'], ['gift', 'Empaque de regalo']] as $s): ?>
        <li class="revelar inline-flex items-center gap-2 rounded-full border-2 border-dashed border-turquesa-400/60 bg-ciruela-950/40 px-4 py-2"><?= icono($s[0], 'size-4 text-turquesa-400') . e($s[1]) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
