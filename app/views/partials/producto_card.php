<?php $desc = Product::discountPercent($p); $agotado = (int)$p['stock'] < 1; ?>
<article class="revelar group relative flex flex-col overflow-hidden rounded-3xl border-2 border-ciruela-900/10 bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-violeta-600/15" data-producto>
  <a href="<?= View::url('producto/' . $p['slug']) ?>" class="etiqueta-cordel relative block aspect-square overflow-hidden bg-violeta-50" aria-label="Ver <?= e($p['name']) ?>">
    <img src="<?= View::asset($p['image']) ?>" alt="<?= e($p['name']) ?>" width="800" height="800" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
    <?php if ($agotado): ?>
      <span class="absolute left-3 top-3 rounded-full bg-tinta px-3 py-1 text-xs font-bold text-white">Agotado</span>
    <?php elseif ($desc): ?>
      <span class="absolute left-3 top-3 rounded-full bg-naranja-500 px-3 py-1 text-xs font-extrabold text-white shadow">−<?= $desc ?>%</span>
    <?php elseif (!empty($p['badge'])): ?>
      <span class="absolute left-3 top-3 rounded-full bg-turquesa-600 px-3 py-1 text-xs font-bold text-white shadow"><?= e($p['badge']) ?></span>
    <?php endif; ?>
  </a>
  <div class="flex flex-1 flex-col gap-2 p-4">
    <div class="flex items-center justify-between gap-2 text-xs font-semibold text-slate-500">
      <span class="truncate"><?= e($p['category_name']) ?></span>
      <?php $nota = $p['rating']; include __DIR__ . '/estrellas.php'; ?>
    </div>
    <h3 class="text-base font-bold leading-snug text-ciruela-900"><a href="<?= View::url('producto/' . $p['slug']) ?>" class="hover:text-violeta-600"><?= e($p['name']) ?></a></h3>
    <p class="line-clamp-2 text-sm text-slate-600"><?= e($p['short_description']) ?></p>
    <div class="mt-auto flex items-end justify-between gap-2 pt-2">
      <div class="leading-tight">
        <?php if ($desc): ?><span class="block text-xs text-slate-500 line-through"><?= dinero($p['price']) ?></span><?php endif; ?>
        <span class="font-display text-xl font-extrabold text-ciruela-900"><?= dinero($p['final_price']) ?></span>
      </div>
      <button type="button" data-agregar="<?= (int)$p['id'] ?>" <?= $agotado ? 'disabled' : '' ?>
        class="inline-flex size-11 shrink-0 items-center justify-center rounded-2xl bg-violeta-600 text-white shadow-md transition hover:bg-naranja-500 hover:shadow-naranja-500/40 active:scale-95 disabled:cursor-not-allowed disabled:bg-slate-300"
        aria-label="Agregar <?= e($p['name']) ?> al carrito"><?= icono('shopping-bag', 'size-5') ?></button>
    </div>
  </div>
</article>
