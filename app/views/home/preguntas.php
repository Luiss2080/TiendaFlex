<?php
$faq = [
    ['¿Cómo se calcula el envío?', 'Dividimos la ciudad por anillos y zonas. Cada una tiene su costo y su tiempo estimado; los ves en el carrito y en el cálculo de Flex Hora antes de pagar.'],
    ['¿Los pagos son reales?', 'No. TiendaFlex es una tienda de ejemplo: el QR, la tarjeta y la opción contra entrega son simulados y rotulados como tales. No se cobra dinero.'],
    ['¿Atienden los domingos?', 'No hay despachos los domingos. Si compras el sábado tarde o el domingo, tu pedido sale el lunes por la mañana.'],
    ['¿Puedo cambiar un producto?', 'Sí, dentro de 7 días y con tu número de pedido. Si llegó dañado, escríbenos con una foto y lo reponemos.'],
    ['¿Cómo sigo mi pedido?', 'Entra a «Seguir pedido» con tu número (por ejemplo TF-EJ-0001) y el teléfono que dejaste al comprar.'],
    ['¿Hacen ventas por mayor?', 'Sí, para eventos y empresas. Escríbenos por WhatsApp o usa el formulario de contacto y te cotizamos.'],
];
?>
<section class="relative overflow-hidden bg-white py-20 fondo-ondas" id="preguntas">
  <?php $deco = 'd'; include __DIR__ . '/../partials/deco.php'; ?>
  <div class="relative z-10 mx-auto max-w-3xl px-4">
    <?php $icono_sec = 'message-circle'; $etiqueta = 'Preguntas frecuentes'; $titulo = 'Lo que más nos'; $resalte = 'preguntan'; $texto = '¿No está tu duda? Flexi te responde en el chat o una persona te atiende por WhatsApp.'; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
    <div class="space-y-3">
      <?php foreach ($faq as $i => $f): ?>
        <details class="revelar group rounded-2xl border-2 border-ciruela-900/10 bg-white px-5 py-4 text-center open:border-violeta-600 open:shadow-lg" <?= $i === 0 ? 'open' : '' ?>>
          <summary class="flex cursor-pointer list-none items-center justify-center gap-3 font-display text-base font-bold text-ciruela-900 [&::-webkit-details-marker]:hidden"><?= icono('message-circle', 'size-5 shrink-0 text-naranja-500') . e($f[0]) . icono('chevron-down', 'size-5 shrink-0 text-violeta-600 transition group-open:rotate-180') ?></summary>
          <p class="mt-3 text-slate-600"><?= e($f[1]) ?></p>
        </details>
      <?php endforeach; ?>
    </div>
    <svg class="mx-auto mt-8 size-32 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg>
  </div>
</section>
