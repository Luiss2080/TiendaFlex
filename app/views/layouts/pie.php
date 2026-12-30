<?php $cats = (new Category())->activeWithCount(); ?>
<footer class="relative mt-20 bg-ciruela-950 text-violeta-100">
  <div class="absolute inset-x-0 -top-px h-6 bg-crema" style="clip-path: polygon(0 0,100% 0,100% 40%,97% 100%,94% 40%,91% 100%,88% 40%,85% 100%,82% 40%,79% 100%,76% 40%,73% 100%,70% 40%,67% 100%,64% 40%,61% 100%,58% 40%,55% 100%,52% 40%,49% 100%,46% 40%,43% 100%,40% 40%,37% 100%,34% 40%,31% 100%,28% 40%,25% 100%,22% 40%,19% 100%,16% 40%,13% 100%,10% 40%,7% 100%,4% 40%,1% 100%,0 40%)" aria-hidden="true"></div>
  <div class="mx-auto grid max-w-7xl gap-10 px-4 pb-10 pt-20 sm:grid-cols-2 lg:grid-cols-4">
    <div>
      <?php $oscuro = true; include __DIR__ . '/../partials/logo.php'; ?>
      <p class="mt-4 max-w-xs text-sm leading-relaxed">La tienda que se dobla a tu medida: moda, calzado, hogar y tecnología con entrega flex por anillos en Santa Cruz de la Sierra.</p>
      <ul class="mt-5 flex gap-3" aria-label="Redes sociales">
        <?php foreach ([['facebook', 'Facebook', 'https://www.facebook.com/'], ['instagram', 'Instagram', 'https://www.instagram.com/'], ['tiktok', 'TikTok', 'https://www.tiktok.com/'], ['youtube', 'YouTube', 'https://www.youtube.com/'], ['whatsapp', 'WhatsApp', whatsapp_url('Hola TiendaFlex')]] as $r): ?>
          <li><a href="<?= e($r[2]) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex size-11 items-center justify-center rounded-2xl bg-white/10 text-white transition hover:-translate-y-1 hover:bg-naranja-500" aria-label="<?= e($r[1]) ?> (abre en otra pestaña)"><?= icono($r[0], 'size-5') ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h3 class="mb-4 flex items-center gap-2 font-display text-base font-extrabold text-white"><?= icono('tags', 'size-5 text-naranja-400') ?>Tienda</h3>
      <ul class="space-y-2.5 text-sm">
        <?php foreach ($cats as $c): ?><li><a href="<?= View::url('tienda/categoria/' . $c['slug']) ?>" class="inline-flex items-center gap-2 hover:text-white"><?= icono('chevron-right', 'size-4 text-turquesa-400') . e($c['name']) ?></a></li><?php endforeach; ?>
        <li><a href="<?= View::url('tienda?oferta=1') ?>" class="inline-flex items-center gap-2 font-bold text-naranja-400 hover:text-white"><?= icono('percent', 'size-4') ?>Ofertas</a></li>
      </ul>
    </div>
    <div>
      <h3 class="mb-4 flex items-center gap-2 font-display text-base font-extrabold text-white"><?= icono('info', 'size-5 text-naranja-400') ?>Ayuda</h3>
      <ul class="space-y-2.5 text-sm">
        <li><a href="<?= View::url('seguimiento') ?>" class="inline-flex items-center gap-2 hover:text-white"><?= icono('route', 'size-4 text-turquesa-400') ?>Seguir mi pedido</a></li>
        <li><a href="<?= View::url('/#preguntas') ?>" class="inline-flex items-center gap-2 hover:text-white"><?= icono('message-circle', 'size-4 text-turquesa-400') ?>Preguntas frecuentes</a></li>
        <li><a href="<?= View::url('nosotros') ?>" class="inline-flex items-center gap-2 hover:text-white"><?= icono('users', 'size-4 text-turquesa-400') ?>Quiénes somos</a></li>
        <li><a href="<?= View::url('contacto') ?>" class="inline-flex items-center gap-2 hover:text-white"><?= icono('mail', 'size-4 text-turquesa-400') ?>Contacto</a></li>
        <li><a href="<?= View::url('login') ?>" class="inline-flex items-center gap-2 hover:text-white"><?= icono('lock', 'size-4 text-turquesa-400') ?>Panel del personal</a></li>
      </ul>
    </div>
    <div>
      <h3 class="mb-4 flex items-center gap-2 font-display text-base font-extrabold text-white"><?= icono('map-pin', 'size-5 text-naranja-400') ?>Visítanos</h3>
      <ul class="space-y-3 text-sm">
        <li class="flex gap-2.5"><?= icono('map-pin', 'size-5 shrink-0 text-turquesa-400') ?><span>Av. San Martín 1230, Equipetrol, Santa Cruz de la Sierra <em class="not-italic text-violeta-100/60">(dirección de ejemplo)</em></span></li>
        <li class="flex gap-2.5"><?= icono('phone', 'size-5 shrink-0 text-turquesa-400') ?><span class="whitespace-nowrap">+591 70000001</span></li>
        <li class="flex gap-2.5"><?= icono('mail', 'size-5 shrink-0 text-turquesa-400') ?><span class="break-all">hola@tiendaflex.example</span></li>
        <li class="flex gap-2.5"><?= icono('clock', 'size-5 shrink-0 text-turquesa-400') ?><span>Lunes a sábado, 9:00 a 19:00</span></li>
      </ul>
    </div>
  </div>
  <div class="border-t border-white/10">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-violeta-100/80 sm:flex-row">
      <p>© <?= date('Y') ?> TiendaFlex. Tienda de ejemplo: productos, precios, personas y pagos son ficticios y simulados.</p>
      <p class="inline-flex items-center gap-1.5"><?= icono('shield-check', 'size-4 text-turquesa-400') ?>Ninguna compra cobra dinero real</p>
    </div>
  </div>
</footer>
