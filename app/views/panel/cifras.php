<?php /* $cifras: [label, valor, formato, icono, color, nota] — cuatro cifras con borde inferior de color y esquina curva. */
$bordes = ['violeta' => 'border-violeta-600', 'naranja' => 'border-naranja-500', 'turquesa' => 'border-turquesa-500'];
$fondos = ['violeta' => 'bg-violeta-100 text-violeta-700', 'naranja' => 'bg-naranja-100 text-naranja-600', 'turquesa' => 'bg-turquesa-100 text-turquesa-700']; ?>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <?php foreach ($cifras as $c): $col = $c['color'] ?? 'violeta'; $f = $c['formato'] ?? ''; ?>
    <div class="relative overflow-hidden rounded-3xl rounded-tr-[2.5rem] border-b-4 <?= $bordes[$col] ?> bg-white p-5 shadow-sm">
      <span class="absolute -right-6 -top-6 size-24 rounded-full <?= $fondos[$col] ?> opacity-60" aria-hidden="true"></span>
      <span class="relative inline-flex size-11 items-center justify-center rounded-2xl <?= $fondos[$col] ?>"><?= icono($c['icono'], 'size-6') ?></span>
      <p class="relative mt-3 text-sm font-bold text-slate-500"><?= e($c['label']) ?></p>
      <p class="relative font-display text-3xl font-extrabold text-ciruela-900"><?= $f === 'dinero' ? dinero($c['valor']) : e($f === 'nota' ? number_format((float)$c['valor'], 1, ',', '') : number_format((float)$c['valor'], 0, ',', '.')) ?></p>
      <p class="relative text-xs font-semibold text-slate-500"><?= e($c['nota'] ?? '') ?></p>
    </div>
  <?php endforeach; ?>
</div>
