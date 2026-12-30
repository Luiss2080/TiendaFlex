<?php /* $etiqueta, $titulo, $resalte, $texto, $claro */ $claro = $claro ?? false; ?>
<div class="revelar mx-auto mb-10 max-w-2xl text-center">
  <span class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1 text-xs font-extrabold uppercase tracking-widest <?= $claro ? 'bg-white/15 text-naranja-400' : 'bg-naranja-100 text-naranja-600' ?>"><?= icono('tag', 'size-3.5') . e($etiqueta) ?></span>
  <h2 class="mt-3 font-display text-3xl font-extrabold leading-tight sm:text-4xl <?= $claro ? 'text-white' : 'text-ciruela-900' ?>"><?= e($titulo) ?> <span class="<?= $claro ? 'text-turquesa-400' : 'text-violeta-600' ?>"><?= e($resalte) ?></span></h2>
  <?php if (!empty($texto)): ?><p class="mt-3 text-base <?= $claro ? 'text-violeta-100' : 'text-slate-600' ?>"><?= e($texto) ?></p><?php endif; ?>
</div>
