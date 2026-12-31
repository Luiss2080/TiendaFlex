<?php
$icono = 'package'; $titulo = $p['name']; $resalte = ''; $texto = $p['brand_name'] ? 'Marca ' . $p['brand_name'] : null;
$miga = [['Tienda', View::url('tienda')], [$p['category_name'], View::url('tienda/categoria/' . $p['category_slug'])], [$p['name'], null]];
include __DIR__ . '/../partials/cabecera_pagina.php';
$desc = Product::discountPercent($p); $agotado = (int)$p['stock'] < 1;
?>
<div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 lg:grid-cols-2">
  <div class="relative overflow-hidden rounded-3xl border-2 border-ciruela-900/10 bg-violeta-50 etiqueta-cordel">
    <img src="<?= View::asset($p['image']) ?>" alt="<?= e($p['name']) ?>" width="800" height="800" class="aspect-square w-full object-cover">
    <?php if ($desc): ?><span class="absolute right-4 top-4 rounded-full bg-naranja-500 px-4 py-1.5 text-sm font-extrabold text-white shadow">−<?= $desc ?>%</span><?php endif; ?>
  </div>
  <div class="flex flex-col gap-5">
    <div class="flex flex-wrap items-center gap-3 text-sm">
      <span class="rounded-full bg-turquesa-100 px-3 py-1 font-bold text-turquesa-700"><?= e($p['category_name']) ?></span>
      <?php $nota = $p['rating']; include __DIR__ . '/../partials/estrellas.php'; ?>
      <span class="text-slate-500"><?= (int)$p['reviews_count'] ? (int)$p['reviews_count'] . ' reseñas' : 'Sin reseñas todavía' ?></span>
    </div>
    <p class="text-lg text-slate-700"><?= e($p['short_description']) ?></p>
    <div class="flex items-end gap-3">
      <span class="font-display text-4xl font-extrabold text-ciruela-900"><?= dinero($p['final_price']) ?></span>
      <?php if ($desc): ?><span class="pb-1 text-lg text-slate-500 line-through"><?= dinero($p['price']) ?></span><?php endif; ?>
    </div>
    <p class="inline-flex w-fit items-center gap-2 rounded-xl px-3 py-1.5 text-sm font-bold <?= $agotado ? 'bg-rose-100 text-rose-800' : ((int)$p['stock'] <= 10 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') ?>">
      <?= icono($agotado ? 'x' : 'package-check', 'size-4') . ($agotado ? 'Agotado por ahora' : ((int)$p['stock'] <= 10 ? 'Quedan solo ' . (int)$p['stock'] . ' unidades' : 'Disponible, listo para despachar')) ?></p>
    <?php if (!$agotado): ?>
    <div class="flex flex-wrap items-center gap-3">
      <div class="inline-flex items-center rounded-2xl border-2 border-ciruela-900/15 bg-white">
        <button type="button" data-cant-menos class="size-12 text-xl font-extrabold hover:text-naranja-500" aria-label="Menos">−</button>
        <input data-cantidad type="number" value="1" min="1" max="<?= min(20, (int)$p['stock']) ?>" class="w-12 bg-transparent text-center font-extrabold outline-none" aria-label="Cantidad">
        <button type="button" data-cant-mas class="size-12 text-xl font-extrabold hover:text-naranja-500" aria-label="Más">+</button>
      </div>
      <button type="button" data-agregar="<?= (int)$p['id'] ?>" data-con-cantidad class="inline-flex flex-1 items-center justify-center gap-2 rounded-2xl bg-violeta-600 px-7 py-3.5 font-extrabold text-white shadow-lg transition hover:bg-naranja-500 sm:flex-none"><?= icono('shopping-bag', 'size-5') ?>Agregar al carrito</button>
    </div>
    <?php endif; ?>
    <div class="rounded-2xl bg-ciruela-900 p-5 text-white">
      <p class="flex items-center gap-2 font-display font-extrabold"><?= icono('truck', 'size-5 text-naranja-400') ?>Entrega flex desde <?= e(dinero_txt(min(array_column($zonas, 'price')))) ?></p>
      <p class="mt-1 text-sm text-violeta-100">Elige tu zona en el carrito y ve la hora exacta de llegada. Cambios dentro de 7 días.</p>
    </div>
    <p class="text-slate-600"><?= e($p['description']) ?></p>
    <p class="text-xs text-slate-500">SKU <?= e($p['sku']) ?> · Producto de una tienda de ejemplo.</p>
  </div>
</div>
<section id="resenas" class="relative overflow-hidden fondo-puntos py-12"><?php $deco = "d"; include __DIR__ . "/../partials/deco.php"; ?><div class="relative z-10 mx-auto grid max-w-7xl gap-8 px-4 lg:grid-cols-2">
  <div>
    <h2 class="mb-4 flex items-center justify-center gap-2 font-display text-2xl font-extrabold text-ciruela-900"><?= icono("star", "size-6 text-naranja-500") ?>Reseñas</h2>
    <?php if (!$resenas): ?><p class="rounded-2xl border-2 border-dashed border-violeta-600/30 bg-white p-6 text-slate-600">Todavía no hay reseñas aprobadas. ¡Sé la primera persona en opinar!</p><?php endif; ?>
    <ul class="space-y-3"><?php foreach ($resenas as $r): ?><li class="rounded-2xl bg-white p-4 text-center ring-1 ring-slate-200"><div class="flex flex-col items-center gap-1"><strong class="text-sm text-ciruela-900"><?= e($r['author']) ?></strong><?php $nota = $r['rating']; include __DIR__ . '/../partials/estrellas.php'; ?></div><p class="mt-1 text-sm text-slate-700"><?= e($r['comment']) ?></p></li><?php endforeach; ?></ul>
  </div>
  <form method="post" action="<?= View::url('producto/' . $p['slug'] . '/resena') ?>" class="space-y-3 rounded-3xl border-2 border-ciruela-900/10 bg-white p-6">
    <input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>">
    <h3 class="font-display text-lg font-extrabold text-ciruela-900">Deja tu reseña</h3>
    <input name="author" required maxlength="100" placeholder="Tu nombre" aria-label="Tu nombre" class="w-full rounded-xl border-2 border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-violeta-600">
    <select name="rating" required aria-label="Nota" class="w-full rounded-xl border-2 border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-violeta-600"><option value="">Nota…</option><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> de 5</option><?php endfor; ?></select>
    <textarea name="comment" required minlength="5" maxlength="600" rows="3" placeholder="Cuéntanos tu experiencia" aria-label="Comentario" class="w-full rounded-xl border-2 border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-violeta-600"></textarea>
    <button class="inline-flex items-center gap-2 rounded-xl bg-ciruela-900 px-5 py-3 text-sm font-extrabold text-white hover:bg-violeta-600"><?= icono('send', 'size-4') ?>Enviar reseña</button>
  </form>
</div></section>
<?php if ($relacionados): ?><section class="relative overflow-hidden fondo-ondas py-14"><?php $deco = "c"; include __DIR__ . "/../partials/deco.php"; ?><div class="relative z-10 mx-auto max-w-7xl px-4"><?php $icono_sec = "gift"; $etiqueta = "Más para ti"; $titulo = "También te"; $resalte = "puede gustar"; $texto = ""; include __DIR__ . "/../partials/seccion_titulo.php"; ?><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4"><?php foreach ($relacionados as $p) { include __DIR__ . '/../partials/producto_card.php'; } ?></div></div></section><?php endif; ?>
