<section class="px-4 pb-4 pt-10">
  <div class="revelar relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-gradient-to-r from-violeta-700 via-ciruela-800 to-ciruela-900 px-6 py-14 text-center text-white sm:px-12 fondo-cuadricula">
    <?php $deco = 'b'; include __DIR__ . '/../partials/deco.php'; ?>
    <div class="relative z-10">
      <svg class="mx-auto size-24 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg>
      <h2 class="mx-auto mt-4 max-w-2xl font-display text-3xl font-extrabold sm:text-4xl">¿Prefieres que te <span class="text-naranja-400">atienda una persona</span>?</h2>
      <p class="mx-auto mt-3 max-w-xl text-violeta-100">Escríbenos por WhatsApp y armamos tu pedido juntos: tallas, colores, regalos y envío.</p>
      <a href="<?= e(whatsapp_url('Hola TiendaFlex, quisiera armar un pedido.')) ?>" target="_blank" rel="noopener" class="mt-7 inline-flex items-center gap-3 rounded-2xl bg-[#25D366] px-8 py-4 text-lg font-extrabold text-ciruela-950 shadow-xl transition hover:-translate-y-0.5 hover:bg-[#1fb857]"><?= icono('whatsapp', 'size-6') ?>Escribir por WhatsApp</a>
    </div>
  </div>
</section>
