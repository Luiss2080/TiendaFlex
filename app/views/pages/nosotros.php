<?php $icono = 'store'; $titulo = 'Quiénes'; $resalte = 'somos'; $texto = 'Una tienda que se dobla a tu medida'; $miga = [['Nosotros', null]]; include __DIR__ . '/../partials/cabecera_pagina.php'; ?>
<div class="relative overflow-hidden fondo-puntos"><?php $deco = "c"; include __DIR__ . "/../partials/deco.php"; ?><div class="relative z-10 mx-auto max-w-7xl px-4 py-14">
  <div class="grid items-center gap-10 lg:grid-cols-2">
    <div class="revelar space-y-4 text-center text-lg text-slate-700">
      <h2 class="font-display text-3xl font-extrabold text-ciruela-900"><span class="mx-auto mb-3 flex size-14 items-center justify-center rounded-2xl bg-violeta-600 text-white animate-resorte"><?= icono("sparkles", "size-7") ?></span>Un resorte, una etiqueta y una promesa</h2>
      <p>TiendaFlex nació para que comprar en Santa Cruz de la Sierra deje de ser una apuesta: eliges, ves cuánto cuesta llegar a tu anillo y sabes <strong>a qué hora</strong> te toca el timbre.</p>
      <p>«Flex» viene del resorte que se dobla sin romperse: nos adaptamos a tu zona, a tu presupuesto y a tu horario. Cada producto cuelga de una etiqueta con su precio final, sin letra chica.</p>
      <p class="rounded-2xl bg-amber-50 p-4 text-base text-amber-900"><strong>Ojo:</strong> TiendaFlex es un proyecto de demostración. Los productos, las personas, los teléfonos y los pagos son ficticios o simulados.</p>
    </div>
    <div class="revelar grid grid-cols-2 gap-4">
      <?php foreach ([['truck', 'Entrega flex', '8 zonas por anillos', 'bg-violeta-600 text-white'], ['clock', 'Ventana exacta', 'Hora de llegada antes de pagar', 'bg-naranja-500 text-ciruela-950'], ['undo-2', 'Cambios fáciles', '7 días con tu número de pedido', 'bg-turquesa-500 text-ciruela-950'], ['message-circle', 'Atención humana', 'WhatsApp y chat con Flexi', 'bg-ciruela-900 text-white']] as $c): ?>
        <div class="group rounded-3xl p-5 text-center shadow-lg transition duration-300 hover:-translate-y-1.5 hover:rotate-1 <?= $c[3] ?>"><span class="mx-auto inline-flex"><?= icono($c[0], 'size-9') ?></span><h3 class="mt-3 font-display text-lg font-extrabold"><?= e($c[1]) ?></h3><p class="mt-1 text-sm opacity-90"><?= e($c[2]) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="mt-16"><?php $icono_sec = "map-pin"; $etiqueta = "Cobertura"; $titulo = "Dónde"; $resalte = "entregamos"; $texto = "Ocho zonas por anillos, con costo y tiempo claros."; include __DIR__ . "/../partials/seccion_titulo.php"; ?></div>
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($zonas as $z): ?><div class="revelar rounded-2xl border-2 border-ciruela-900/10 bg-white p-5 text-center transition duration-300 hover:-translate-y-1.5 hover:shadow-xl"><span class="inline-flex size-10 items-center justify-center rounded-full bg-violeta-100 font-display text-sm font-extrabold text-violeta-700"><?= (int)$z['ring'] ?></span><h3 class="mt-2 font-display font-bold text-ciruela-900"><?= e($z['name']) ?></h3><p class="text-sm text-slate-600"><?= e($z['description']) ?></p><p class="mt-2 text-sm font-extrabold text-naranja-600"><?= dinero($z['price']) ?> · <?= (int)$z['eta_minutes'] ?> min</p></div><?php endforeach; ?>
  </div>
</div>
</div>
