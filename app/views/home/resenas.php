<?php if ($resenas): ?>
<section class="bg-turquesa-100 py-20" id="opiniones">
  <div class="mx-auto max-w-7xl px-4">
    <?php $etiqueta = 'Opiniones'; $titulo = 'Lo que dicen quienes ya'; $resalte = 'recibieron'; $texto = 'Reseñas de ejemplo de clientes ficticios.'; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
    <div class="grid gap-5 md:grid-cols-3">
      <?php foreach ($resenas as $r): ?>
        <figure class="revelar flex flex-col rounded-3xl bg-white p-6 shadow-md ring-1 ring-turquesa-600/20">
          <?= icono('message-square', 'size-8 text-turquesa-500') ?>
          <?php $nota = $r['rating']; include __DIR__ . '/../partials/estrellas.php'; ?>
          <blockquote class="mt-3 flex-1 text-base font-medium text-ciruela-900">«<?= e($r['comment']) ?>»</blockquote>
          <figcaption class="mt-4 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span class="inline-flex size-11 items-center justify-center rounded-full bg-violeta-600 font-display text-sm font-extrabold text-white"><?= e(iniciales(str_replace(' (ejemplo)', '', $r['author']))) ?></span>
            <span class="text-sm leading-tight"><strong class="block text-ciruela-900"><?= e($r['author']) ?></strong><a href="<?= View::url('producto/' . $r['product_slug']) ?>" class="text-violeta-700 hover:underline"><?= e($r['product_name']) ?></a></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
