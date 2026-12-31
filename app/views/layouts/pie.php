<?php $cats = $catsNav ?? (new Category())->activeWithCount(); $at = atencion_estado();
$titulo = function ($t, $i) { return '<h3 class="mb-4 flex items-center justify-center gap-2.5 font-display text-base font-extrabold text-white xl:justify-start"><span class="size-2 rounded-full bg-naranja-400" aria-hidden="true"></span>' . e($t) . '</h3>'; };
$columna = 'revelar border-white/10 xl:border-l xl:border-turquesa-400/20 xl:pl-8';
$correo = 'hola@tiendaflex.example'; $mapa = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Av. San Martín 1230, Equipetrol, Santa Cruz de la Sierra'); ?>
<footer class="relative mt-24 overflow-hidden pb-20 sm:pb-0 bg-ciruela-950 text-violeta-100">
  <div class="absolute inset-x-0 -top-px h-6 bg-crema" style="clip-path: polygon(0 0,100% 0,100% 40%,97% 100%,94% 40%,91% 100%,88% 40%,85% 100%,82% 40%,79% 100%,76% 40%,73% 100%,70% 40%,67% 100%,64% 40%,61% 100%,58% 40%,55% 100%,52% 40%,49% 100%,46% 40%,43% 100%,40% 40%,37% 100%,34% 40%,31% 100%,28% 40%,25% 100%,22% 40%,19% 100%,16% 40%,13% 100%,10% 40%,7% 100%,4% 40%,1% 100%,0 40%)" aria-hidden="true"></div>
  <span class="pointer-events-none absolute inset-0 fondo-cuadricula opacity-60" aria-hidden="true"></span>
  <span class="absolute inset-x-0 top-6 h-px bg-gradient-to-r from-transparent via-naranja-500 to-transparent" aria-hidden="true"></span>
  <div class="relative mx-auto w-full max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
    <?php include __DIR__ . '/../partials/pie_cierre.php'; ?>

    <div class="grid gap-y-10 border-t border-turquesa-400/25 py-10 sm:grid-cols-2 xl:grid-cols-[minmax(0,2.8fr)_minmax(0,4.2fr)_minmax(0,3fr)_minmax(0,3.8fr)] xl:py-12">
      <div class="revelar flex flex-col items-center justify-center text-center sm:col-span-2 xl:col-span-1 xl:pr-8">
        <?php $oscuro = true; include __DIR__ . '/../partials/logo.php'; ?>
        <p class="mt-3 max-w-xs text-balance text-sm leading-relaxed">La tienda que se dobla a tu medida: moda, calzado, hogar y tecnología con entrega flex por anillos en Santa Cruz de la Sierra.</p>
        <div class="mt-5"><?php $redes_clase = 'size-11 bg-white/10 text-white ring-1 ring-white/10 hover:bg-naranja-500'; include __DIR__ . '/../partials/redes.php'; ?></div>
      </div>

      <nav aria-label="Tienda" class="<?= $columna ?> sm:col-span-2 xl:col-span-1">
        <?= $titulo('Tienda', 'store') ?>
        <ul class="grid gap-x-4 sm:grid-cols-2">
          <?php foreach ($cats as $c) { $f = ['tienda/categoria/' . $c['slug'], $c['name'], $c['icon']]; include __DIR__ . '/../partials/pie_ficha.php'; } ?>
          <?php $f = ['tienda?oferta=1', 'Ofertas', 'percent', 'font-extrabold text-naranja-400']; include __DIR__ . '/../partials/pie_ficha.php'; ?>
        </ul>
        <a href="<?= View::url('/#flex-hora') ?>" class="mt-4 flex items-center gap-3 rounded-2xl border border-dashed border-naranja-400/60 bg-white/5 p-3 text-left transition hover:bg-white/10"><span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-naranja-500 text-white"><?= icono('truck', 'size-5') ?></span><span class="text-sm leading-tight"><strong class="block font-display text-white">Pide antes de las 18:00</strong>Calcula tu ventana de entrega flex</span><?= icono('arrow-right', 'ml-auto size-4 shrink-0 text-naranja-400') ?></a>
      </nav>

      <nav aria-label="TiendaFlex" class="<?= $columna ?>">
        <?= $titulo('TiendaFlex', 'life-buoy') ?>
        <ul>
          <?php foreach ([['seguimiento', 'Seguir mi pedido', 'route'], ['/#flex-hora', 'Flex Hora', 'clock'], ['/#preguntas', 'Preguntas frecuentes', 'circle-help'], ['nosotros', 'Quiénes somos', 'users'], ['contacto', 'Contacto', 'messages-square'], ['login', 'Panel del personal', 'lock']] as $f) { include __DIR__ . '/../partials/pie_ficha.php'; } ?>
        </ul>
      </nav>

      <div class="<?= $columna ?>">
        <?= $titulo('Visítanos', 'map-pin') ?>
        <ul class="space-y-3 text-sm font-semibold">
          <li><a href="tel:+59170000001" class="group/f flex items-center gap-3 text-base font-extrabold text-white"><span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-turquesa-400 ring-1 ring-white/10"><?= icono('phone', 'size-[1.05rem]') ?></span><span class="whitespace-nowrap tabular-nums">+591 70000001</span></a></li>
          <li class="flex items-center gap-3"><span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-turquesa-400 ring-1 ring-white/10"><?= icono('mail', 'size-[1.05rem]') ?></span><a href="mailto:<?= e($correo) ?>" class="min-w-0 hover:text-white"><?= e($correo) ?></a><button type="button" data-copiar="<?= e($correo) ?>" class="inline-flex size-9 shrink-0 items-center justify-center rounded-full text-violeta-100/80 transition hover:bg-white/10 hover:text-white" aria-label="Copiar el correo" title="Copiar"><?= icono('copy', 'size-4') ?></button></li>
          <li><a href="<?= e($mapa) ?>" target="_blank" rel="noopener" class="flex items-center gap-3 hover:text-white"><span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-turquesa-400 ring-1 ring-white/10"><?= icono('map-pin', 'size-[1.05rem]') ?></span><span>Av. San Martín 1230, Equipetrol, Santa Cruz de la Sierra <em class="not-italic text-violeta-100/70">(de ejemplo)</em></span></a></li>
          <li class="flex items-center gap-3"><span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-turquesa-400 ring-1 ring-white/10"><?= icono('clock', 'size-[1.05rem]') ?></span><span>Lunes a sábado, 9:00 a 19:00
            <span class="mt-0.5 flex items-center gap-2 text-[13px] font-bold <?= $at['abierto'] ? 'text-emerald-400' : 'text-violeta-100/70' ?>" data-atencion><span class="size-2 shrink-0 rounded-full <?= $at['abierto'] ? 'animate-pulsar bg-emerald-400' : 'bg-white/40' ?>" aria-hidden="true"></span><span data-atencion-etiqueta><?= $at['abierto'] ? 'Atendiendo ahora' : 'Cerrado ahora' ?></span></span></span></li>
        </ul>
        <p class="mt-4 flex flex-wrap gap-2" aria-label="Medios de pago simulados">
          <?php foreach ([['qr-code', 'QR'], ['credit-card', 'Tarjeta'], ['banknote', 'Contra entrega']] as $m): ?><span class="inline-flex items-center gap-1.5 rounded-full border border-dashed border-turquesa-400/60 px-3 py-1 text-xs font-bold"><?= icono($m[0], 'size-3.5 text-turquesa-400') . $m[1] ?> <span class="text-violeta-100/70">simulado</span></span><?php endforeach; ?>
        </p>
      </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 border-t border-turquesa-400/25 py-4 text-xs text-violeta-100/85">
      <p class="md:pl-24">© <?= date('Y') ?> TiendaFlex. Tienda de ejemplo: productos, precios, personas y pagos son ficticios y simulados.</p>
      <div class="flex w-full items-center gap-5 sm:w-auto">
        <?php foreach ([['privacidad', 'Privacidad'], ['terminos', 'Términos'], ['cookies', 'Cookies']] as $l): ?><a href="<?= View::url('legal/' . $l[0]) ?>" class="py-2 font-semibold transition hover:text-naranja-400"><?= $l[1] ?></a><?php endforeach; ?>
        <span class="hidden items-center gap-1.5 lg:inline-flex"><?= icono('shield-check', 'size-4 text-turquesa-400') ?>Ninguna compra cobra dinero real</span>
        <button type="button" data-subir class="ml-auto inline-flex size-11 items-center justify-center rounded-full bg-naranja-500 text-white shadow-lg shadow-naranja-500/30 transition hover:-translate-y-1 hover:bg-naranja-400 active:scale-95" aria-label="Volver arriba" title="Volver arriba"><?= icono('arrow-up', 'size-5') ?></button>
      </div>
    </div>
  </div>
</footer>
