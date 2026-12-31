<?php /* Fila de enlace del pie con ficha de icono. Espera $f = [ruta, texto, icono, (opcional) clase del texto]. */ ?>
<li><a href="<?= View::url($f[0]) ?>" class="group/f flex items-center gap-3 rounded-xl py-1 text-sm font-semibold text-violeta-100 transition hover:text-white">
  <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-turquesa-400 ring-1 ring-white/10 transition duration-300 group-hover/f:-rotate-6 group-hover/f:bg-naranja-500 group-hover/f:text-white"><?= icono($f[2], 'size-[1.05rem]') ?></span>
  <span class="<?= $f[3] ?? '' ?>"><?= e($f[1]) ?></span>
</a></li>
