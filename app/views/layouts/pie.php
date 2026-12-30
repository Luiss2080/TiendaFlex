<?php $cats = $catsNav ?? (new Category())->activeWithCount(); $at = atencion_estado();
$titulo = function ($t, $i) { return '<h3 class="mb-4 flex items-center justify-center gap-2 font-display text-base font-extrabold text-white sm:justify-start">' . icono($i, 'size-5 text-naranja-400') . e($t) . '</h3>'; };
$fila = 'inline-flex items-center justify-center gap-2 transition hover:translate-x-1 hover:text-white sm:justify-start'; ?>
<footer class="relative mt-24 overflow-hidden bg-ciruela-950 text-center text-violeta-100 sm:text-left">
  <div class="absolute inset-x-0 -top-px h-6 bg-crema" style="clip-path: polygon(0 0,100% 0,100% 40%,97% 100%,94% 40%,91% 100%,88% 40%,85% 100%,82% 40%,79% 100%,76% 40%,73% 100%,70% 40%,67% 100%,64% 40%,61% 100%,58% 40%,55% 100%,52% 40%,49% 100%,46% 40%,43% 100%,40% 40%,37% 100%,34% 40%,31% 100%,28% 40%,25% 100%,22% 40%,19% 100%,16% 40%,13% 100%,10% 40%,7% 100%,4% 40%,1% 100%,0 40%)" aria-hidden="true"></div>
  <span class="pointer-events-none absolute inset-0 fondo-cuadricula opacity-60" aria-hidden="true"></span>
  <div class="relative mx-auto max-w-7xl px-4 pt-20">
    <div class="relative grid items-center gap-6 overflow-hidden rounded-[2rem] bg-gradient-to-r from-violeta-700 to-ciruela-800 p-6 ring-1 ring-white/15 sm:p-8 lg:grid-cols-[auto_1fr_auto]">
      <svg class="mx-auto size-20 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg>
      <div class="text-center lg:text-left"><h2 class="font-display text-2xl font-extrabold text-white sm:text-3xl">Cuéntanos qué buscas. <span class="text-naranja-400">Lo armamos contigo.</span></h2><p class="mt-1 text-violeta-100">Completa la frase y seguimos por WhatsApp.</p>
        <form data-wa-form data-wa="<?= e(whatsapp_url('')) ?>" class="mt-4 flex items-center gap-2 rounded-full border border-white/25 bg-ciruela-950/60 p-1.5"><label class="flex min-w-0 flex-1 items-center gap-2 pl-4 text-base font-semibold"><span class="shrink-0 font-extrabold text-naranja-400">Necesito</span><input type="text" maxlength="200" data-wa-texto placeholder="una polera talla M…" aria-label="Necesito… cuéntanos qué" class="h-11 w-full min-w-0 bg-transparent text-white outline-none placeholder:text-white/60"></label><button type="submit" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-[#25D366] text-ciruela-950 sm:w-auto sm:px-5" aria-label="Enviar por WhatsApp"><?= icono('whatsapp', 'size-5') ?><span class="ml-2 hidden font-extrabold sm:inline">Enviar</span></button></form></div>
      <a href="<?= e(whatsapp_url('Hola TiendaFlex, quiero hacer una consulta.')) ?>" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#25D366] px-7 py-4 font-extrabold text-ciruela-950 shadow-xl transition hover:-translate-y-0.5"><?= icono('whatsapp', 'size-6') ?>Escribir ahora</a>
    </div>
  </div>
  <div class="relative mx-auto grid max-w-7xl gap-10 px-4 pb-10 pt-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.3fr]">
    <div class="flex flex-col items-center sm:items-start">
      <?php $oscuro = true; include __DIR__ . '/../partials/logo.php'; ?>
      <p class="mt-4 max-w-xs text-sm leading-relaxed">La tienda que se dobla a tu medida: moda, calzado, hogar y tecnología con entrega flex por anillos en Santa Cruz de la Sierra.</p>
      <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-bold"><span class="size-2.5 rounded-full <?= $at['abierto'] ? 'bg-emerald-400 animate-pulsar' : 'bg-slate-400' ?>" aria-hidden="true"></span><?= e($at['texto']) ?></p>
      <ul class="mt-5 flex flex-wrap justify-center gap-3 sm:justify-start" aria-label="Redes sociales">
        <?php foreach ([['facebook', 'Facebook', 'https://www.facebook.com/'], ['instagram', 'Instagram', 'https://www.instagram.com/'], ['tiktok', 'TikTok', 'https://www.tiktok.com/'], ['youtube', 'YouTube', 'https://www.youtube.com/'], ['whatsapp', 'WhatsApp', whatsapp_url('Hola TiendaFlex')]] as $r): ?>
          <li><a href="<?= e($r[2]) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex size-11 items-center justify-center rounded-2xl bg-white/10 text-white transition hover:-translate-y-1 hover:rotate-6 hover:bg-naranja-500" aria-label="<?= e($r[1]) ?> (abre en otra pestaña)"><?= icono($r[0], 'size-5') ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div><?= $titulo('Tienda', 'store') ?>
      <ul class="space-y-2.5 text-sm">
        <?php foreach ($cats as $c): ?><li><a href="<?= View::url('tienda/categoria/' . $c['slug']) ?>" class="<?= $fila ?>"><?= icono($c['icon'], 'size-4 text-turquesa-400') . e($c['name']) ?></a></li><?php endforeach; ?>
        <li><a href="<?= View::url('tienda?oferta=1') ?>" class="<?= $fila ?> font-bold text-naranja-400"><?= icono('percent', 'size-4') ?>Ofertas</a></li>
      </ul>
    </div>
    <div><?= $titulo('Ayuda', 'life-buoy') ?>
      <ul class="space-y-2.5 text-sm">
        <li><a href="<?= View::url('seguimiento') ?>" class="<?= $fila ?>"><?= icono('route', 'size-4 text-turquesa-400') ?>Seguir mi pedido</a></li>
        <li><a href="<?= View::url('/#flex-hora') ?>" class="<?= $fila ?>"><?= icono('clock', 'size-4 text-turquesa-400') ?>Flex Hora</a></li>
        <li><a href="<?= View::url('/#preguntas') ?>" class="<?= $fila ?>"><?= icono('message-circle', 'size-4 text-turquesa-400') ?>Preguntas frecuentes</a></li>
        <li><a href="<?= View::url('nosotros') ?>" class="<?= $fila ?>"><?= icono('users', 'size-4 text-turquesa-400') ?>Quiénes somos</a></li>
        <li><a href="<?= View::url('contacto') ?>" class="<?= $fila ?>"><?= icono('mail', 'size-4 text-turquesa-400') ?>Contacto</a></li>
        <li><a href="<?= View::url('login') ?>" class="<?= $fila ?>"><?= icono('lock', 'size-4 text-turquesa-400') ?>Panel del personal</a></li>
      </ul>
    </div>
    <div class="sm:col-span-2 lg:col-span-1"><?= $titulo('Visítanos', 'map-pin') ?>
      <ul class="space-y-3 text-sm">
        <li class="flex justify-center gap-2.5 sm:justify-start"><?= icono('map-pin', 'size-5 shrink-0 text-turquesa-400') ?><a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode('Av. San Martín, Equipetrol, Santa Cruz de la Sierra') ?>" target="_blank" rel="noopener" class="hover:text-white">Av. San Martín 1230, Equipetrol, Santa Cruz de la Sierra <em class="not-italic text-violeta-100/60">(de ejemplo)</em></a></li>
        <li class="flex justify-center gap-2.5 sm:justify-start"><?= icono('phone', 'size-5 shrink-0 text-turquesa-400') ?><a href="tel:+59170000001" class="whitespace-nowrap hover:text-white">+591 70000001</a></li>
        <li class="flex justify-center gap-2.5 sm:justify-start"><?= icono('mail', 'size-5 shrink-0 text-turquesa-400') ?><a href="mailto:hola@tiendaflex.example" class="break-all hover:text-white">hola@tiendaflex.example</a><button type="button" data-copiar="hola@tiendaflex.example" class="inline-flex size-7 shrink-0 items-center justify-center rounded-lg text-violeta-100/70 hover:bg-white/10 hover:text-white" aria-label="Copiar el correo" title="Copiar"><?= icono('copy', 'size-4') ?></button></li>
        <li class="flex justify-center gap-2.5 sm:justify-start"><?= icono('clock', 'size-5 shrink-0 text-turquesa-400') ?><span>Lunes a sábado, 9:00 a 19:00</span></li>
      </ul>
      <p class="mt-5 flex flex-wrap justify-center gap-2 sm:justify-start" aria-label="Medios de pago simulados">
        <?php foreach ([['qr-code', 'QR'], ['credit-card', 'Tarjeta'], ['banknote', 'Contra entrega']] as $m): ?><span class="inline-flex items-center gap-1.5 rounded-full border border-dashed border-turquesa-400/60 px-3 py-1 text-xs font-bold"><?= icono($m[0], 'size-3.5 text-turquesa-400') . $m[1] ?></span><?php endforeach; ?>
      </p>
    </div>
  </div>
  <div class="relative border-t border-white/10">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-5 text-xs text-violeta-100/80 sm:flex-row">
      <p>© <?= date('Y') ?> TiendaFlex. Tienda de ejemplo: productos, precios, personas y pagos son ficticios y simulados.</p>
      <p class="flex flex-wrap items-center justify-center gap-4"><?php foreach ([['privacidad', 'Privacidad'], ['terminos', 'Términos'], ['cookies', 'Cookies']] as $l): ?><a href="<?= View::url('legal/' . $l[0]) ?>" class="py-1 font-semibold hover:text-naranja-400"><?= $l[1] ?></a><?php endforeach; ?><span class="inline-flex items-center gap-1.5"><?= icono('shield-check', 'size-4 text-turquesa-400') ?>Ninguna compra cobra dinero real</span></p>
    </div>
  </div>
  <button type="button" data-subir class="oculto fixed bottom-24 right-5 z-40 inline-flex size-12 items-center justify-center rounded-2xl bg-ciruela-900 text-white shadow-xl ring-2 ring-white/30 transition hover:-translate-y-1 hover:bg-naranja-500" aria-label="Volver arriba"><?= icono('arrow-up', 'size-6') ?></button>
</footer>
