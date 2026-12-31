<?php /* Un grupo desplegable de la barra de escritorio. Espera $gid, $g (de nav_datos.php) y $activo. */
$abre = false; foreach ($g[2] as $i) { if (strpos($i[0], '#') === false && $activo($i[0])) { $abre = true; } } ?>
<div data-grupo class="relative">
  <button type="button" data-grupo-boton aria-expanded="false" aria-haspopup="true" aria-controls="grupo-<?= e($gid) ?>" class="group/b inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-2 text-sm font-bold transition xl:px-4 <?= $abre ? 'bg-ciruela-900 text-white' : 'text-ciruela-900 hover:bg-violeta-100' ?>"><?= icono($g[1], 'size-4') . e($g[0]) . icono('chevron-down', 'size-4 transition duration-300 group-aria-expanded/b:rotate-180') ?></button>
  <div id="grupo-<?= e($gid) ?>" data-grupo-panel class="oculto absolute left-1/2 top-full z-50 w-[22rem] -translate-x-1/2 pt-2">
    <ul class="animate-desplegar relative space-y-1 rounded-3xl border-2 border-ciruela-900/10 bg-white p-2.5 shadow-2xl shadow-ciruela-900/20">
      <?php foreach ($g[2] as $i): ?>
        <li><a href="<?= View::url($i[0]) ?>" class="group flex items-center gap-3 rounded-2xl p-2.5 text-left transition hover:bg-violeta-50">
          <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-violeta-100 text-violeta-700 transition duration-300 group-hover:rotate-6 group-hover:bg-violeta-600 group-hover:text-white"><?= icono($i[3], 'size-5') ?></span>
          <span class="min-w-0 leading-tight"><span class="block text-sm font-extrabold text-ciruela-900"><?= e($i[1]) ?></span><span class="block text-xs font-medium text-slate-600"><?= e($i[2]) ?></span></span>
          <?= icono('chevron-right', 'ml-auto size-4 shrink-0 text-violeta-600 opacity-0 transition group-hover:translate-x-0.5 group-hover:opacity-100') ?>
        </a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
