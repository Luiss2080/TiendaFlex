<?php $oscuro = $oscuro ?? false; ?>
<a href="<?= View::url('/') ?>" class="inline-flex items-center gap-2.5 font-display text-xl font-extrabold tracking-tight <?= $oscuro ? 'text-white' : 'text-ciruela-900' ?>" aria-label="TiendaFlex, ir al inicio">
  <svg class="size-10 drop-shadow" aria-hidden="true"><use href="#logo-flex"/></svg>
  <span>Tienda<span class="text-naranja-500">Flex</span></span>
</a>
