<?php $items = [['truck', 'Envío flex por anillos'], ['badge-check', 'Pagos simulados y seguros'], ['undo-2', 'Cambios en 7 días'], ['qr-code', 'Paga con QR'], ['map-pin', 'Toda la mancha urbana'], ['message-circle', 'Soporte por WhatsApp'], ['gift', 'Empaque de regalo gratis'], ['percent', 'Combo Resorte: hasta 10% menos'], ['truck', 'Envío gratis desde Bs 500']]; ?>
<div class="overflow-hidden border-y-4 border-ciruela-900 bg-naranja-500 py-3.5 text-ciruela-950" aria-label="Beneficios de TiendaFlex">
  <div class="flex w-max animate-marquee gap-10 whitespace-nowrap font-display text-sm font-extrabold uppercase tracking-wider">
    <?php for ($v = 0; $v < 2; $v++): foreach ($items as $it): ?>
      <span class="inline-flex items-center gap-2.5" <?= $v ? 'aria-hidden="true"' : '' ?>><?= icono($it[0], 'size-5') . e($it[1]) ?><span class="text-ciruela-900/50">✦</span></span>
    <?php endforeach; endfor; ?>
  </div>
</div>
