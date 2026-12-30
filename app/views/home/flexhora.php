<?php /* La idea propia del rubro: «Flex Hora», la ventana de entrega prometida por anillo y presupuesto. */ ?>
<section id="flex-hora" class="relative overflow-hidden bg-ciruela-900 py-20 text-white fondo-cuadricula" data-flex>
  <?php $deco = "d"; include __DIR__ . "/../partials/deco.php"; ?>
  <div class="mx-auto max-w-7xl px-4">
    <?php $icono_sec = "clock"; $claro = true; $etiqueta = 'Idea Flex Hora'; $titulo = 'Elige tu zona y te decimos'; $resalte = 'a qué hora llega'; $texto = 'Calculamos la ventana de entrega según la hora actual, el anillo donde vives y lo que quieres gastar.'; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
    <div class="grid items-center gap-8 lg:grid-cols-[1fr_1.15fr]">
      <div class="revelar rounded-3xl bg-white/10 p-6 ring-1 ring-white/20 backdrop-blur">
        <label for="flex-zona" class="flex items-center gap-2 text-sm font-extrabold"><?= icono('map-pin', 'size-5 text-naranja-400') ?>¿En qué zona estás?</label>
        <select id="flex-zona" data-flex-zona class="mt-2 w-full rounded-2xl border-2 border-white/20 bg-ciruela-950 px-4 py-3.5 text-base font-bold text-white outline-none focus:border-turquesa-400">
          <?php foreach ($zonas as $i => $z): ?><option value="<?= (int)$z['id'] ?>" <?= $i === 3 ? 'selected' : '' ?>><?= e($z['name']) ?> — <?= e(dinero_txt($z['price'])) ?></option><?php endforeach; ?>
        </select>
        <div class="mt-6 flex items-center justify-between">
          <label for="flex-presupuesto" class="flex items-center gap-2 text-sm font-extrabold"><?= icono('wallet', 'size-5 text-naranja-400') ?>¿Cuánto quieres gastar?</label>
          <output data-flex-valor class="rounded-xl bg-naranja-500 px-3 py-1 text-sm font-extrabold whitespace-nowrap">Bs&nbsp;250</output>
        </div>
        <input id="flex-presupuesto" data-flex-presupuesto type="range" min="50" max="<?= max(500, (int)$rango['max']) ?>" step="10" value="250" class="mt-3 h-2 w-full cursor-pointer accent-naranja-500">
        <div class="mt-1 flex justify-between text-xs text-violeta-100"><span class="whitespace-nowrap">Bs&nbsp;50</span><span class="whitespace-nowrap">Bs&nbsp;<?= max(500, (int)$rango['max']) ?></span></div>
        <svg viewBox="0 0 300 150" class="mt-6 w-full" role="img" aria-label="Anillos de Santa Cruz: el anillo de tu zona se resalta">
          <g fill="none" stroke="#2dd4bf" stroke-linecap="round" transform="translate(150 150)">
            <?php foreach ([1 => 22, 2 => 44, 3 => 66, 4 => 88, 5 => 110, 6 => 132] as $a => $r): ?><path data-anillo="<?= $a ?>" d="M<?= -$r ?> 0A<?= $r ?> <?= $r ?> 0 0 1 <?= $r ?> 0" class="opacity-25 transition-all duration-500" stroke-width="3"/><?php endforeach; ?>
            <circle data-pin r="7" fill="#f97316" stroke="#fff" stroke-width="3" cy="-10" class="transition-transform duration-700"/>
          </g>
        </svg>
      </div>
      <div class="revelar rounded-3xl bg-gradient-to-br from-violeta-700 to-ciruela-800 p-7 shadow-2xl ring-1 ring-white/20 sm:p-9" aria-live="polite">
        <div data-flex-resultado class="min-h-52"><p class="text-violeta-100">Calculando tu ventana de entrega…</p></div>
        <a href="<?= View::url('tienda') ?>" class="mt-6 inline-flex items-center gap-2 rounded-2xl bg-naranja-500 px-6 py-3.5 font-extrabold text-white transition hover:bg-naranja-400"><?= icono('shopping-bag', 'size-5') ?>Ir a comprar</a>
      </div>
    </div>
  </div>
</section>
