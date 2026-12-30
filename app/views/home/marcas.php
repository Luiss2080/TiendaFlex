<?php $marcas = ['Tarope Wear' => 'shirt', 'Urbano Sur' => 'building-2', 'Camba Kicks' => 'footprints', 'Pirí Home' => 'lamp', 'Equipetrol Lab' => 'glasses', 'Mamoré Gear' => 'backpack', 'Chaco Design' => 'badge-check', 'Lomas Tech' => 'headphones']; ?>
<section class="relative overflow-hidden bg-violeta-50 py-16 fondo-ondas" aria-label="Marcas aliadas">
  <div class="relative z-10 mx-auto max-w-7xl px-4">
    <?php $icono_sec = 'badge-check'; $etiqueta = 'Marcas aliadas'; $titulo = 'Marcas que'; $resalte = 'nos acompañan'; $texto = 'Marcas ficticias creadas para esta tienda de ejemplo.'; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
  </div>
  <div class="relative z-10 overflow-hidden">
    <div class="flex w-max animate-marquee gap-5 [animation-direction:reverse] hover:[animation-play-state:paused]">
      <?php for ($v = 0; $v < 2; $v++): foreach ($marcas as $n => $i): ?>
        <span class="inline-flex items-center gap-3 rounded-2xl border-2 border-ciruela-900/10 bg-white px-6 py-4 font-display text-lg font-extrabold text-ciruela-900 shadow-sm" <?= $v ? 'aria-hidden="true"' : '' ?>><?= icono($i, 'size-7 text-violeta-600') . e($n) ?></span>
      <?php endforeach; endfor; ?>
    </div>
  </div>
</section>
