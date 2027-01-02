<?php /* $cifras: label, valor, formato, icono, color, nota, pill, pct (anillo) o serie (minigráfico). Cuatro cifras altas con esquina curva. */
$bordes = ['violeta' => 'border-violeta-600', 'naranja' => 'border-naranja-500', 'turquesa' => 'border-turquesa-500'];
$fondos = ['violeta' => 'bg-violeta-100 text-violeta-700', 'naranja' => 'bg-naranja-100 text-naranja-600', 'turquesa' => 'bg-turquesa-100 text-turquesa-700'];
$cinta = ['violeta' => 'from-violeta-500 to-ciruela-900', 'naranja' => 'from-naranja-400 to-naranja-600', 'turquesa' => 'from-turquesa-400 to-turquesa-700'];
$trazo = ['violeta' => '#7C3AED', 'naranja' => '#F97316', 'turquesa' => '#14B8A6']; ?>
<div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
  <?php foreach ($cifras as $i => $c): $col = $c['color'] ?? 'violeta'; $f = $c['formato'] ?? ''; ?>
    <div class="animate-entrar group relative overflow-hidden rounded-3xl rounded-tr-[2.5rem] border-b-4 <?= $bordes[$col] ?> bg-white p-3.5 pt-5 sm:p-5 sm:pt-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
      <span class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r <?= $cinta[$col] ?>" aria-hidden="true"></span>
      <span class="absolute -right-6 -top-6 size-24 rounded-full <?= $fondos[$col] ?> opacity-60 transition duration-500 group-hover:scale-125" aria-hidden="true"></span>
      <div class="relative flex items-start justify-between gap-2">
        <p class="text-xs font-bold text-slate-600 sm:text-sm"><?= e($c['label']) ?></p>
        <span class="inline-flex size-9 shrink-0 sm:size-11 items-center justify-center rounded-2xl <?= $fondos[$col] ?> bg-gradient-to-br <?= $cinta[$col] ?> !text-white shadow-md transition group-hover:animate-resorte"><?= icono($c['icono'], 'size-6') ?></span>
      </div>
      <p data-cuenta class="relative mt-1 break-words text-center font-display text-xl sm:text-3xl font-extrabold leading-tight text-ciruela-900"><?= $f === 'dinero' ? dinero($c['valor']) : e($f === 'nota' ? number_format((float)$c['valor'], 1, ',', '') : number_format((float)$c['valor'], 0, ',', '.')) ?></p>
      <div class="relative mt-3 border-t-2 border-dashed border-slate-200 pt-3">
        <div class="flex flex-col items-center justify-between gap-2 text-center sm:flex-row sm:items-end sm:text-left">
          <div class="min-w-0">
            <?php if (!empty($c['pill'])): ?><span class="inline-flex max-w-full items-center rounded-full <?= $fondos[$col] ?> px-2.5 py-0.5 text-xs font-extrabold"><span class="truncate"><?= e($c['pill']) ?></span></span><?php endif; ?>
            <p class="mt-1.5 text-xs font-semibold text-slate-500"><?= e($c['nota'] ?? '') ?></p>
          </div>
          <?php if (isset($c['pct'])): $r = 20; $len = 2 * M_PI * $r; ?>
            <svg viewBox="0 0 52 52" class="size-14 shrink-0 -rotate-90" role="img" aria-label="<?= (int)$c['pct'] ?> por ciento">
              <circle cx="26" cy="26" r="<?= $r ?>" fill="none" stroke="#E7E3F0" stroke-width="6"/>
              <circle class="trazar" cx="26" cy="26" r="<?= $r ?>" fill="none" stroke="<?= $trazo[$col] ?>" stroke-width="6" stroke-linecap="round" stroke-dasharray="<?= round($len * $c['pct'] / 100, 1) ?> <?= round($len, 1) ?>"/>
              <text x="26" y="26" transform="rotate(90 26 26)" text-anchor="middle" dominant-baseline="central" font-size="11" font-weight="800" fill="#1E1B2E"><?= (int)$c['pct'] ?>%</text>
            </svg>
          <?php elseif (!empty($c['serie'])): $max = max(1, max($c['serie'])); $pts = []; foreach ($c['serie'] as $k => $n) { $pts[] = round($k * 100 / 6, 1) . ',' . round(30 - $n / $max * 26, 1); } ?>
            <svg viewBox="0 0 100 32" preserveAspectRatio="none" class="h-12 w-24 shrink-0" role="img" aria-label="Altas de los últimos 7 días">
              <polygon points="0,32 <?= implode(' ', $pts) ?> 100,32" fill="<?= $trazo[$col] ?>" opacity=".15"/>
              <polyline class="trazar" points="<?= implode(' ', $pts) ?>" fill="none" stroke="<?= $trazo[$col] ?>" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
            </svg>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
