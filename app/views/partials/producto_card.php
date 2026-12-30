<?php $desc = Product::discountPercent($p); $agotado = (int)$p['stock'] < 1; ?>
<article class="revelar group relative flex flex-col overflow-hidden rounded-3xl border-2 border-ciruela-900/10 bg-white text-center shadow-sm transition duration-300 hover:-translate-y-2 hover:rotate-[.6deg] hover:shadow-2xl hover:shadow-violeta-600/20" data-producto>
  <a href="<?= View::url('producto/' . $p['slug']) ?>" class="etiqueta-cordel relative block aspect-square overflow-hidden bg-violeta-50" aria-label="Ver <?= e($p['name']) ?>">
    <img src="<?= View::asset($p['image']) ?>" alt="<?= e($p['name']) ?>" width="800" height="800" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-110 group-hover:-rotate-1">
    <?php if ($agotado): ?><span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-tinta px-3 py-1 text-xs font-bold text-white"><?= icono('x', 'size-3.5') ?>Agotado</span>
    <?php elseif ($desc): ?><span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-naranja-500 px-3 py-1 text-xs font-extrabold text-white shadow"><?= icono('percent', 'size-3.5') ?>−<?= $desc ?>%</span>
    <?php elseif (!empty($p['badge'])): ?><span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-turquesa-600 px-3 py-1 text-xs font-bold text-white shadow"><?= icono('sparkles', 'size-3.5') . e($p['badge']) ?></span><?php endif; ?>
    <span class="absolute inset-x-0 bottom-0 flex translate-y-full items-center justify-center gap-1.5 bg-ciruela-900/90 py-2 text-xs font-extrabold text-white transition group-hover:translate-y-0"><?= icono('eye', 'size-4') ?>Ver detalle</span>
  </a>
  <div class="flex flex-1 flex-col items-center gap-2 p-4">
    <span class="inline-flex items-center gap-1.5 rounded-full bg-violeta-50 px-3 py-1 text-xs font-bold text-violeta-700"><?= icono('tags', 'size-3.5') . e($p['category_name']) ?></span>
    <h3 class="text-base font-bold leading-snug text-ciruela-900"><a href="<?= View::url('producto/' . $p['slug']) ?>" class="hover:text-violeta-600"><?= e($p['name']) ?></a></h3>
    <?php $nota = $p['rating']; include __DIR__ . '/estrellas.php'; ?>
    <p class="line-clamp-2 text-sm text-slate-600"><?= e($p['short_description']) ?></p>
    <p class="inline-flex items-center gap-1.5 text-xs font-bold text-turquesa-700"><?= icono('truck', 'size-4') ?>Entrega flex</p>
    <div class="mt-auto w-full border-t-2 border-dashed border-ciruela-900/10 pt-3">
      <div class="leading-tight">
        <?php if ($desc): ?><span class="block text-xs text-slate-500 line-through"><?= dinero($p['price']) ?></span><?php endif; ?>
        <span class="font-display text-2xl font-extrabold text-ciruela-900"><?= dinero($p['final_price']) ?></span>
      </div>
      <button type="button" data-agregar="<?= (int)$p['id'] ?>" <?= $agotado ? 'disabled' : '' ?> class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-violeta-600 py-3 text-sm font-extrabold text-white shadow-md transition hover:bg-naranja-500 hover:shadow-naranja-500/40 active:scale-95 disabled:cursor-not-allowed disabled:bg-slate-300" aria-label="Agregar <?= e($p['name']) ?> al carrito"><?= icono('shopping-bag', 'size-5') . ($agotado ? 'Sin stock' : 'Agregar') ?></button>
    </div>
  </div>
</article>
