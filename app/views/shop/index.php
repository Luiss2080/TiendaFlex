<?php
$titulo = $categoria ? $categoria['name'] : 'Toda la'; $resalte = $categoria ? '' : 'tienda';
if ($filtros['oferta']) { $titulo = 'Ofertas'; $resalte = 'activas'; }
$icono = 'store'; $texto = $resultado['total'] . ' productos' . ($filtros['q'] !== '' ? ' para «' . $filtros['q'] . '»' : '');
$miga = [['Tienda', $categoria || $filtros['oferta'] ? View::url('tienda') : null]]; if ($categoria) { $miga[] = [$categoria['name'], null]; }
include __DIR__ . '/../partials/cabecera_pagina.php';
$base = $categoria ? 'tienda/categoria/' . $categoria['slug'] : 'tienda';
$qs = function (array $extra = []) use ($filtros) { $q = array_filter(array_merge($filtros, ['category' => '', 'pagina' => ''], $extra), fn($v) => $v !== '' && $v !== 0 && $v !== null); return $q ? '?' . http_build_query($q) : ''; };
?>
<div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 lg:grid-cols-[18rem_1fr]">
  <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start" aria-label="Filtros">
    <form method="get" action="<?= View::url($base) ?>" class="space-y-5 rounded-3xl border-2 border-ciruela-900/10 bg-white p-5">
      <div>
        <label for="f-q" class="mb-1.5 flex items-center gap-2 text-sm font-extrabold text-ciruela-900"><?= icono('search', 'size-4 text-violeta-600') ?>Buscar</label>
        <input id="f-q" name="q" value="<?= e($filtros['q']) ?>" placeholder="Nombre o marca" class="w-full rounded-xl border-2 border-slate-200 px-3 py-2.5 text-sm font-semibold outline-none focus:border-violeta-600">
      </div>
      <div>
        <p class="mb-1.5 flex items-center gap-2 text-sm font-extrabold text-ciruela-900"><?= icono('wallet', 'size-4 text-violeta-600') ?>Precio (Bs)</p>
        <div class="grid grid-cols-2 gap-2">
          <input name="min" type="number" min="0" value="<?= e($filtros['min']) ?>" placeholder="Desde <?= (int)$rango['min'] ?>" aria-label="Precio mínimo" class="rounded-xl border-2 border-slate-200 px-3 py-2.5 text-sm font-semibold outline-none focus:border-violeta-600">
          <input name="max" type="number" min="0" value="<?= e($filtros['max']) ?>" placeholder="Hasta <?= (int)$rango['max'] ?>" aria-label="Precio máximo" class="rounded-xl border-2 border-slate-200 px-3 py-2.5 text-sm font-semibold outline-none focus:border-violeta-600">
        </div>
      </div>
      <div>
        <label for="f-o" class="mb-1.5 flex items-center gap-2 text-sm font-extrabold text-ciruela-900"><?= icono('sliders-horizontal', 'size-4 text-violeta-600') ?>Ordenar</label>
        <select id="f-o" name="orden" class="w-full rounded-xl border-2 border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-violeta-600">
          <?php foreach ([''=>'Destacados', 'precio_asc'=>'Precio: menor a mayor', 'precio_desc'=>'Precio: mayor a menor', 'nombre'=>'Nombre A–Z', 'novedad'=>'Más nuevos'] as $v => $l): ?><option value="<?= $v ?>" <?= $filtros['orden'] === $v ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
        </select>
      </div>
      <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="stock" value="1" <?= $filtros['stock'] ? 'checked' : '' ?> class="size-4 accent-violeta-600">Solo con stock</label>
      <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="oferta" value="1" <?= $filtros['oferta'] ? 'checked' : '' ?> class="size-4 accent-naranja-500">Solo ofertas</label>
      <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-violeta-600 py-3 text-sm font-extrabold text-white hover:bg-naranja-500"><?= icono('filter', 'size-4') ?>Aplicar filtros</button>
    </form>
    <nav class="rounded-3xl border-2 border-ciruela-900/10 bg-white p-3" aria-label="Categorías">
      <a href="<?= View::url('tienda') ?>" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-bold <?= !$categoria ? 'bg-ciruela-900 text-white' : 'hover:bg-violeta-50' ?>">Todas</a>
      <?php foreach ($categorias as $c): ?>
        <a href="<?= View::url('tienda/categoria/' . $c['slug']) ?>" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-sm font-bold <?= $categoria && $categoria['id'] == $c['id'] ? 'bg-ciruela-900 text-white' : 'hover:bg-violeta-50' ?>"><span class="inline-flex items-center gap-2"><?= icono($c['icon'], 'size-4') . e($c['name']) ?></span><span class="text-xs opacity-70"><?= (int)$c['products_count'] ?></span></a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <section>
    <?php if (!$resultado['data']): ?>
      <div class="rounded-3xl border-2 border-dashed border-violeta-600/30 bg-white p-12 text-center">
        <svg class="mx-auto size-28" aria-hidden="true"><use href="#flexi"/></svg>
        <h2 class="mt-3 font-display text-xl font-extrabold text-ciruela-900">No encontramos productos con esos filtros</h2>
        <p class="mt-1 text-slate-600">Prueba con otra palabra o quita algún filtro.</p>
        <a href="<?= View::url('tienda') ?>" class="mt-5 inline-flex items-center gap-2 rounded-2xl bg-violeta-600 px-6 py-3 font-extrabold text-white hover:bg-naranja-500"><?= icono('refresh-cw', 'size-5') ?>Ver todo el catálogo</a>
      </div>
    <?php else: ?>
      <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3"><?php foreach ($resultado['data'] as $p) { include __DIR__ . '/../partials/producto_card.php'; } ?></div>
      <?php if ($resultado['last_page'] > 1): ?>
        <nav class="mt-10 flex flex-wrap items-center justify-center gap-2" aria-label="Paginación">
          <?php for ($i = 1; $i <= $resultado['last_page']; $i++): ?>
            <a href="<?= View::url($base) . $qs(['pagina' => $i > 1 ? $i : '']) ?>" class="inline-flex size-11 items-center justify-center rounded-xl text-sm font-extrabold <?= $i === $resultado['page'] ? 'bg-ciruela-900 text-white' : 'bg-white text-ciruela-900 ring-1 ring-slate-200 hover:bg-violeta-100' ?>" <?= $i === $resultado['page'] ? 'aria-current="page"' : '' ?>><?= $i ?></a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>
