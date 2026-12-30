<?php
/* Adornos flotantes del rubro (etiquetas, resortes, paquetes, estrellas) para que ninguna sección quede vacía.
   $deco: 'a' | 'b' | 'c' | 'd' cambia la composición. Se ocultan en pantallas chicas para no tapar texto. */
$deco = $deco ?? 'a';
$tag = '<svg viewBox="0 0 64 64" class="size-full" aria-hidden="true"><path d="M8 26l20-18h28v28L36 56z" fill="currentColor" stroke="#1E1B2E" stroke-width="3" stroke-linejoin="round"/><circle cx="42" cy="22" r="5" fill="#FFF8F0" stroke="#1E1B2E" stroke-width="2.5"/></svg>';
$resorte = '<svg viewBox="0 0 48 80" class="size-full" aria-hidden="true"><path d="M10 10c20-8 28 2 28 2s-24 6-26 14 26 4 26 4-24 6-26 14 26 4 26 4-24 8-28 16" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round"/></svg>';
$caja = '<svg viewBox="0 0 64 64" class="size-full" aria-hidden="true"><path d="M8 20l24-10 24 10v26L32 56 8 46z" fill="currentColor" stroke="#1E1B2E" stroke-width="3" stroke-linejoin="round"/><path d="M8 20l24 10 24-10M32 30v26" fill="none" stroke="#1E1B2E" stroke-width="3"/></svg>';
$estrella = '<svg viewBox="0 0 24 24" class="size-full" aria-hidden="true"><path d="M12 2l2.4 7.6H22l-6.2 4.6 2.4 7.6L12 17l-6.2 4.8 2.4-7.6L2 9.6h7.6z" fill="currentColor"/></svg>';
$anillo = '<svg viewBox="0 0 64 64" class="size-full" aria-hidden="true"><circle cx="32" cy="32" r="24" fill="none" stroke="currentColor" stroke-width="5" stroke-dasharray="3 9" stroke-linecap="round"/></svg>';
$mapa = [
  'a' => [[$tag, 'left-[4%] top-10 size-14 text-naranja-500 -rotate-12', '0s'], [$resorte, 'right-[5%] top-16 h-20 w-12 text-violeta-500', '-1s'], [$caja, 'left-[8%] bottom-8 size-16 text-naranja-400', '-2s'], [$estrella, 'right-[10%] bottom-12 size-9 text-turquesa-500', '-3s']],
  'b' => [[$resorte, 'left-[3%] top-12 h-24 w-14 text-turquesa-400', '0s'], [$tag, 'right-[4%] top-10 size-16 text-violeta-400 rotate-12', '-1.5s'], [$anillo, 'right-[8%] bottom-8 size-20 text-white/50', '-2s'], [$estrella, 'left-[10%] bottom-10 size-8 text-naranja-400', '-1s']],
  'c' => [[$caja, 'right-[4%] top-10 size-16 text-turquesa-500', '0s'], [$estrella, 'left-[5%] top-14 size-10 text-naranja-500', '-2s'], [$tag, 'left-[7%] bottom-10 size-14 text-violeta-500 rotate-6', '-1s'], [$resorte, 'right-[9%] bottom-6 h-20 w-12 text-naranja-400', '-3s']],
  'd' => [[$anillo, 'left-[3%] top-8 size-20 text-violeta-300', '0s'], [$tag, 'right-[5%] top-14 size-14 text-naranja-400 -rotate-6', '-2s'], [$caja, 'left-[6%] bottom-10 size-14 text-turquesa-400', '-1s'], [$estrella, 'right-[8%] bottom-14 size-8 text-white', '-3s']],
];
foreach ($mapa[$deco] as $d): ?>
  <span aria-hidden="true" class="pointer-events-none absolute z-0 hidden animate-flotar opacity-80 lg:block <?= $d[1] ?>" style="animation-delay: <?= $d[2] ?>"><?= $d[0] ?></span>
<?php endforeach; ?>
