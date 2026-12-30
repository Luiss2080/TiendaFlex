<?php if ($resenas): ?>
<section class="relative overflow-hidden bg-turquesa-100 py-20 fondo-cinta" id="opiniones">
  <?php $deco = 'c'; include __DIR__ . '/../partials/deco.php'; ?>
  <div class="relative z-10 mx-auto max-w-7xl px-4">
    <?php $icono_sec = 'message-square'; $etiqueta = 'Opiniones'; $titulo = 'Lo que dicen quienes ya'; $resalte = 'recibieron'; $texto = 'Reseñas de ejemplo de clientes ficticios.'; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
    <div class="grid gap-5 md:grid-cols-3">
      <?php foreach ($resenas as $r): ?>
        <figure class="revelar group flex flex-col items-center rounded-3xl bg-white p-6 text-center shadow-md ring-1 ring-turquesa-600/20 transition duration-300 hover:-translate-y-2 hover:shadow-xl">
          <span class="inline-flex size-14 items-center justify-center rounded-2xl bg-turquesa-500 text-white transition group-hover:animate-resorte"><?= icono('message-square', 'size-7') ?></span>
          <div class="mt-3"><?php $nota = $r['rating']; include __DIR__ . '/../partials/estrellas.php'; ?></div>
          <blockquote class="mt-3 flex-1 text-base font-medium text-ciruela-900">«<?= e($r['comment']) ?>»</blockquote>
          <figcaption class="mt-4 flex w-full flex-col items-center gap-2 border-t-2 border-dashed border-slate-200 pt-4">
            <span class="inline-flex size-12 items-center justify-center rounded-full bg-violeta-600 font-display text-sm font-extrabold text-white"><?= e(iniciales(str_replace(' (ejemplo)', '', $r['author']))) ?></span>
            <span class="text-sm leading-tight"><strong class="block text-ciruela-900"><?= e($r['author']) ?></strong><a href="<?= View::url('producto/' . $r['product_slug']) ?>" class="inline-flex items-center gap-1 text-violeta-700 hover:underline"><?= icono('package', 'size-3.5') . e($r['product_name']) ?></a></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
