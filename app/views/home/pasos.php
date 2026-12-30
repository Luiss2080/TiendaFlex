<section class="mx-auto max-w-7xl px-4 py-20" id="como-funciona">
  <?php $etiqueta = 'Cómo funciona'; $titulo = 'De tu pantalla a tu puerta en'; $resalte = 'cuatro pasos'; $texto = null; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
  <ol class="relative grid gap-6 md:grid-cols-4">
    <span class="absolute left-[12%] right-[12%] top-9 hidden border-t-4 border-dashed border-violeta-600/30 md:block" aria-hidden="true"></span>
    <?php foreach ([['search', 'Elige', 'Recorre las categorías o usa el buscador. Cada etiqueta muestra el precio final.', 'bg-violeta-600'], ['map-pin', 'Marca tu zona', 'Indica tu anillo y ve el costo y la ventana de entrega antes de pagar.', 'bg-naranja-500'], ['qr-code', 'Paga (simulado)', 'QR, tarjeta o contra entrega. En esta tienda de ejemplo no se cobra dinero real.', 'bg-turquesa-600'], ['package-check', 'Recibe', 'Sigue el pedido paso a paso con tu número y tu teléfono.', 'bg-ciruela-900']] as $i => $p): ?>
      <li class="revelar relative rounded-3xl border-2 border-ciruela-900/10 bg-white p-6 text-center shadow-sm">
        <span class="relative mx-auto inline-flex size-[4.5rem] items-center justify-center rounded-3xl <?= $p[3] ?> text-white shadow-lg"><?= icono($p[0], 'size-8') ?><span class="absolute -right-2 -top-2 inline-flex size-7 items-center justify-center rounded-full bg-crema text-sm font-extrabold text-ciruela-900 ring-2 ring-ciruela-900"><?= $i + 1 ?></span></span>
        <h3 class="mt-4 font-display text-lg font-extrabold text-ciruela-900"><?= e($p[1]) ?></h3>
        <p class="mt-2 text-sm text-slate-600"><?= e($p[2]) ?></p>
      </li>
    <?php endforeach; ?>
  </ol>
</section>
