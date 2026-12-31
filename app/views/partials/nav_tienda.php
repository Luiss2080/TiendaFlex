<?php /* Panel grande de «Tienda»: categorías, marcas y Flex Hora. Espera $catsNav, $marcasNav y $enTienda. */ ?>
<div data-grupo>
        <button type="button" data-grupo-boton aria-expanded="false" aria-haspopup="true" aria-controls="mega-tienda" class="group/b inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-2 text-sm font-bold transition xl:px-4 <?= $enTienda ? 'bg-ciruela-900 text-white' : 'text-ciruela-900 hover:bg-violeta-100' ?>"><?= icono('store', 'size-4') ?>Tienda<?= icono('chevron-down', 'size-4 transition group-aria-expanded/b:rotate-180') ?></button>
        <div id="mega-tienda" data-grupo-panel class="oculto absolute left-1/2 top-full z-50 w-[58rem] max-w-[calc(100vw-2rem)] -translate-x-1/2 pt-1">
          <div class="relative grid animate-desplegar grid-cols-[1.5fr_1fr_1fr] gap-4 rounded-3xl border-2 border-ciruela-900/10 bg-white p-4 shadow-2xl ">
            
            <ul class="grid grid-cols-2 gap-2">
              <?php foreach ($catsNav as $c): ?>
                <li><a href="<?= View::url('tienda/categoria/' . $c['slug']) ?>" class="group flex items-center gap-3 rounded-2xl p-3 transition hover:bg-violeta-50"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-violeta-100 text-violeta-700 transition group-hover:bg-violeta-600 group-hover:text-white"><?= icono($c['icon'], 'size-6') ?></span><span class="leading-tight"><strong class="block text-sm text-ciruela-900"><?= e($c['name']) ?></strong><span class="text-xs text-slate-500"><?= (int)$c['products_count'] ?> productos</span></span></a></li>
              <?php endforeach; ?>
              <li><a href="<?= View::url('tienda') ?>" class="flex h-full items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-violeta-600/40 p-3 text-sm font-extrabold text-violeta-700 hover:bg-violeta-50"><?= icono('arrow-right', 'size-4') ?>Ver todo</a></li>
            </ul>
            <div class="rounded-2xl bg-violeta-50 p-4 text-center"><p class="mb-3 flex items-center justify-center gap-2 font-display text-sm font-extrabold text-ciruela-900"><?= icono('badge-check', 'size-4 text-naranja-500') ?>Marcas</p>
              <ul class="space-y-1.5"><?php foreach ($marcasNav as $m): ?><li><a href="<?= View::url('tienda?q=' . rawurlencode($m['name'])) ?>" class="flex items-center justify-center gap-2 rounded-xl bg-white px-3 py-2 text-sm font-bold text-ciruela-900 transition hover:-translate-y-0.5 hover:bg-violeta-600 hover:text-white"><?= icono('tag', 'size-4') . e($m['name']) ?></a></li><?php endforeach; ?></ul></div>
            <a href="<?= View::url('/#flex-hora') ?>" class="relative flex flex-col items-center justify-center gap-2 overflow-hidden rounded-2xl bg-gradient-to-br from-ciruela-900 to-violeta-700 p-5 text-center text-white fondo-anillos">
              <svg class="size-20 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg>
              <strong class="font-display text-base">Flex Hora</strong><span class="text-xs text-violeta-100">Elige tu zona y mira a qué hora te llega.</span>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-naranja-500 px-3 py-1.5 text-xs font-extrabold"><?= icono('clock', 'size-3.5') ?>Calcular</span>
            </a>
          </div>
        </div>
      </div>
