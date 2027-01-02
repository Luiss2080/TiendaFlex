<?php
$miga = ['Resumen']; $icono = 'layout-dashboard'; $t1 = 'Buenas,'; $t2 = e(explode(' ', (string)($yo['name'] ?? ''))[0] ?: 'equipo'); $texto = 'Así va TiendaFlex hoy. Todos los datos son de ejemplo y los pagos, simulados.';
$acciones = '<a href="' . View::url('panel/m/pedidos') . '" class="inline-flex h-11 items-center gap-2 rounded-2xl bg-white px-5 text-sm font-extrabold text-ciruela-900 shadow-lg transition hover:-translate-y-0.5 hover:bg-naranja-100">' . icono('receipt', 'size-4') . 'Ver pedidos</a>';
if (!Auth::puede('pedidos')) { $acciones = ''; }
$t2 = html_entity_decode($t2);
$color = 'violeta'; $ante = 'Tu día de un vistazo';
$vivas = [['Ventas 14 días', dinero(array_sum(array_column($ventas, 'total')))], ['Por preparar', (int)($estados['pendiente'] ?? 0) + (int)($estados['preparando'] ?? 0)], ['Stock bajo', count($bajos)]];
include __DIR__ . '/hero.php';
?>
<div class="mt-6"><?php include __DIR__ . '/cifras.php'; ?></div>
<?php
$max = max(1, max(array_column($ventas, 'total')));
$totalDias = array_sum(array_column($ventas, 'total'));
$colores = ['pendiente' => '#f59e0b', 'preparando' => '#7c3aed', 'en_camino' => '#0ea5e9', 'entregado' => '#14b8a6', 'cancelado' => '#f43f5e'];
$sum = max(1, array_sum($estados)); $acum = 0; $circ = 2 * M_PI * 15.9;
?>
<div class="mt-6 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
  <section class="panel-caja rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <header class="mb-4 flex flex-wrap items-center justify-between gap-2"><h2 class="flex items-center gap-2 font-display text-lg font-extrabold text-ciruela-900"><?= icono('bar-chart-3', 'size-5 text-violeta-600') ?>Ventas de los últimos 14 días</h2><p class="text-sm font-bold text-slate-500">Total <?= dinero($totalDias, 'text-ciruela-900') ?></p></header>
    <svg viewBox="0 0 560 210" class="w-full" role="img" aria-label="Gráfico de barras de ventas diarias en bolivianos">
      <?php foreach ($ventas as $i => $v): $h = $v['total'] / $max * 150; $x = 12 + $i * 39.5; ?>
        <g><title><?= e(fecha_corta($v['dia']) . ': ' . dinero_txt($v['total'])) ?></title>
          <rect x="<?= $x ?>" y="<?= 170 - $h ?>" width="28" height="<?= max(2, $h) ?>" rx="8" fill="<?= $i === 13 ? '#f97316' : ($i % 2 ? '#8b5cf6' : '#7c3aed') ?>"/>
          <text x="<?= $x + 14 ?>" y="192" text-anchor="middle" font-size="10" font-weight="700" fill="#64748b"><?= date('d', strtotime($v['dia'])) ?></text></g>
      <?php endforeach; ?>
      <path d="M0 170H560" stroke="#e2e8f0" stroke-width="2"/>
    </svg>
  </section>
  <section class="panel-caja rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <h2 class="mb-4 flex items-center gap-2 font-display text-lg font-extrabold text-ciruela-900"><?= icono('truck', 'size-5 text-naranja-500') ?>Pedidos por estado</h2>
    <div class="flex items-center gap-5">
      <svg viewBox="0 0 36 36" class="size-36 shrink-0 -rotate-90" role="img" aria-label="Gráfico circular de pedidos por estado">
        <?php foreach ($colores as $k => $c): $n = $estados[$k] ?? 0; if (!$n) { continue; } $len = $n / $sum * $circ; ?>
          <circle cx="18" cy="18" r="15.9" fill="none" stroke="<?= $c ?>" stroke-width="5" stroke-dasharray="<?= $len ?> <?= $circ - $len ?>" stroke-dashoffset="<?= -$acum ?>"/>
        <?php $acum += $len; endforeach; ?>
      </svg>
      <ul class="min-w-0 flex-1 space-y-1.5 text-sm"><?php foreach ($colores as $k => $c): ?><li class="flex items-center justify-between gap-2"><span class="inline-flex items-center gap-2 font-bold"><i class="size-3 rounded-full" style="background:<?= $c ?>"></i><?= e(estados('pedido')[$k][0]) ?></span><strong><?= (int)($estados[$k] ?? 0) ?></strong></li><?php endforeach; ?></ul>
    </div>
  </section>
</div>
<div class="mt-6 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
  <section class="panel-caja rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <header class="mb-3 flex items-center justify-between"><h2 class="flex items-center gap-2 font-display text-lg font-extrabold text-ciruela-900"><?= icono('receipt', 'size-5 text-violeta-600') ?>Últimos pedidos</h2><?php if (Auth::puede('pedidos')): ?><a href="<?= View::url('panel/m/pedidos') ?>" class="text-sm font-extrabold text-violeta-700 hover:underline">Ver todos</a><?php endif; ?></header>
    <div class="overflow-x-auto"><table class="tabla-tarjetas w-full text-center text-sm"><thead><tr class="text-xs uppercase tracking-wider text-slate-500"><th class="p-2">Pedido</th><th class="p-2">Cliente</th><th class="p-2">Total</th><th class="p-2">Estado</th></tr></thead><tbody class="divide-y divide-slate-100">
      <?php foreach ($pedidos as $p): ?><tr><td data-label="Pedido" class="p-2"><?= Celda::render('codigo', $p['order_number']) ?></td><td data-label="Cliente" class="p-2"><?= Celda::persona($p['customer_name'], $p['zona'] ?? '') ?></td><td data-label="Total" class="p-2"><?= dinero($p['total_amount'], 'font-bold') ?></td><td data-label="Estado" class="p-2"><?= pastilla('pedido', $p['status']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </section>
  <div class="space-y-6">
    <section class="panel-caja rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200"><h2 class="mb-3 flex items-center gap-2 font-display text-lg font-extrabold text-ciruela-900"><?= icono('alert-triangle', 'size-5 text-naranja-500') ?>Stock bajo</h2>
      <?php if (!$bajos): ?><p class="rounded-2xl bg-emerald-50 p-4 text-sm font-bold text-emerald-800">Todo el catálogo tiene stock suficiente.</p><?php endif; ?>
      <ul class="space-y-2"><?php foreach ($bajos as $b): ?><li class="flex items-center gap-3"><img src="<?= e(View::asset($b['image'])) ?>" alt="" class="size-11 rounded-xl bg-violeta-50 object-cover"><span class="min-w-0 flex-1 truncate text-sm font-bold"><?= e($b['name']) ?></span><?= Celda::render('stock', $b['stock']) ?></li><?php endforeach; ?></ul></section>
    <section class="rounded-3xl bg-ciruela-900 p-6 text-white"><h2 class="mb-3 flex items-center gap-2 font-display text-lg font-extrabold"><?= icono('trending-up', 'size-5 text-turquesa-400') ?>Más vendidos</h2>
      <ol class="space-y-2.5 text-sm"><?php foreach ($top as $i => $t): ?><li class="flex items-center gap-3"><span class="inline-flex size-7 items-center justify-center rounded-full bg-naranja-500 text-xs font-extrabold"><?= $i + 1 ?></span><span class="min-w-0 flex-1 truncate font-bold"><?= e($t['name']) ?></span><span class="whitespace-nowrap text-violeta-100"><?= (int)$t['unidades'] ?> u.</span></li><?php endforeach; ?></ol></section>
  </div>
</div>
