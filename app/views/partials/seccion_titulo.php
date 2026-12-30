<?php /* $etiqueta, $titulo, $resalte, $texto, $claro, $icono_sec — título y descripción SIEMPRE centrados. */
$claro = $claro ?? false; $icono_sec = $icono_sec ?? "sparkles"; $__c = $claro; ?>
<div class="revelar relative z-10 mx-auto mb-12 max-w-2xl text-center">
  <span class="mx-auto inline-flex size-14 items-center justify-center rounded-2xl shadow-lg <?= $claro ? 'bg-naranja-500 text-white' : 'bg-ciruela-900 text-naranja-400' ?> animate-resorte"><?= icono($icono_sec, 'size-7') ?></span>
  <p class="mt-3"><span class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1 text-xs font-extrabold uppercase tracking-widest <?= $claro ? 'bg-white/15 text-naranja-400' : 'bg-naranja-100 text-naranja-600' ?>"><?= icono('tag', 'size-3.5') . e($etiqueta) ?></span></p>
  <h2 class="mt-3 font-display text-3xl font-extrabold leading-tight sm:text-4xl <?= $claro ? 'text-white' : 'text-ciruela-900' ?>"><?= e($titulo) ?> <span class="<?= $claro ? 'text-turquesa-400' : 'text-violeta-600' ?>"><?= e($resalte) ?></span></h2>
  <svg viewBox="0 0 120 14" class="mx-auto mt-3 h-3.5 w-28 <?= $claro ? 'text-naranja-400' : 'text-naranja-500' ?>" aria-hidden="true"><path d="M2 8l9-5 9 8 9-8 9 8 9-8 9 8 9-8 9 8 9-8 9 8 9-8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
  <?php if (!empty($texto)): ?><p class="mt-3 text-base <?= $claro ? 'text-violeta-100' : 'text-slate-600' ?>"><?= e($texto) ?></p><?php endif; ?>
</div>
<?php $claro = false; unset($icono_sec, $texto, $__c); ?>
