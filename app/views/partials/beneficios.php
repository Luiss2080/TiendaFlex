<?php /* $b: resultado de BeneficiosService::calcular. Medidor de los dos beneficios del carrito. */ ?>
<div class="mb-8 grid gap-4 md:grid-cols-2" data-beneficios>
  <section class="revelar relative overflow-hidden rounded-3xl bg-gradient-to-br from-violeta-600 to-ciruela-900 p-5 text-center text-white">
    <h2 class="flex items-center justify-center gap-2 font-display text-lg font-extrabold"><?= icono('percent', 'size-5 text-naranja-400') ?>Combo <span class="text-turquesa-400">Resorte</span></h2>
    <p class="mt-1 text-sm text-violeta-100"><?= $b['porcentaje'] ? 'Ya tienes ' . (int)$b['porcentaje'] . '% de descuento por comprar de ' . (int)$b['categorias'] . ' estantes.' : 'Suma productos de 3 estantes distintos (5%) o de 4 (10%).' ?><?= $b['porcentaje'] === 5 ? ' Un estante más y sube a 10%.' : '' ?></p>
    <ol class="mt-3 flex items-center justify-center gap-2" aria-label="<?= (int)$b['categorias'] ?> estantes distintos en tu carrito">
      <?php for ($i = 1; $i <= 4; $i++): $on = $b['categorias'] >= $i; ?><li class="flex size-12 items-center justify-center rounded-2xl font-display font-extrabold transition <?= $on ? 'animate-resorte bg-naranja-500' : 'border-2 border-dashed border-white/40 text-white/70' ?>"><?= $on ? icono('check-circle', 'size-6') : $i ?></li><?php endfor; ?>
    </ol>
  </section>
  <section class="revelar relative overflow-hidden rounded-3xl bg-gradient-to-br from-turquesa-700 to-ciruela-900 p-5 text-center text-white">
    <h2 class="flex items-center justify-center gap-2 font-display text-lg font-extrabold"><?= icono('truck', 'size-5 text-naranja-400') ?>Envío Flex <span class="text-naranja-400">gratis</span></h2>
    <p class="mt-1 text-sm text-turquesa-100"><?= $b['envio_gratis'] ? '¡Lo lograste! Tu envío va por nuestra cuenta.' : 'Te faltan ' . dinero($b['falta_envio']) . ' para que el envío sea gratis.' ?></p>
    <div class="mt-4 h-4 overflow-hidden rounded-full bg-white/20" role="progressbar" aria-label="Avance hacia el envío gratis" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int)$b['avance_envio'] ?>"><span class="fondo-diagonal block h-full rounded-full bg-naranja-500 transition-all duration-700" style="width:<?= (int)$b['avance_envio'] ?>%"></span></div>
    <p class="mt-2 flex justify-between text-xs font-bold text-turquesa-100"><span><?= (int)$b['avance_envio'] ?>%</span><span class="whitespace-nowrap">Meta: <?= dinero(BeneficiosService::META_ENVIO) ?></span></p>
  </section>
</div>
