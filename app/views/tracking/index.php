<?php $icono = 'route'; $titulo = 'Seguir mi'; $resalte = 'pedido'; $texto = 'Con tu número y tu teléfono'; $miga = [['Seguimiento', null]]; include __DIR__ . '/../partials/cabecera_pagina.php'; $cls = 'text-center w-full rounded-xl border-2 border-slate-200 px-3.5 py-3 text-sm font-semibold outline-none focus:border-violeta-600'; ?>
<div class="mx-auto grid max-w-5xl gap-8 px-4 py-10 md:grid-cols-[22rem_1fr]">
  <form method="post" action="<?= View::url('seguimiento') ?>" class="h-fit space-y-4 rounded-3xl border-2 border-ciruela-900/10 bg-white p-6">
    <input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>">
    <div><label for="t-n" class="mb-1 block text-center text-sm font-bold">Número de pedido</label><input id="t-n" name="numero" value="<?= e($numero) ?>" placeholder="TF-EJ-0001" class="<?= $cls ?>" required></div>
    <div><label for="t-t" class="mb-1 block text-center text-sm font-bold">Teléfono con el que compraste</label><input id="t-t" name="telefono" placeholder="+591 70000000" class="<?= $cls ?>" required></div>
    <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-violeta-600 py-3 font-extrabold text-white hover:bg-naranja-500"><?= icono('search', 'size-5') ?>Buscar pedido</button>
  </form>
  <section>
    <?php if ($pedido): ?>
      <div class="rounded-3xl bg-white p-6 ring-2 ring-turquesa-500/40">
        <div class="flex flex-col items-center gap-2 text-center"><h2 class="font-display text-2xl font-extrabold text-ciruela-900"><?= e($pedido['order_number']) ?></h2><?= pastilla('pedido', $pedido['status']) ?></div>
        <p class="mt-1 text-center text-sm text-slate-600">Para <?= e($pedido['customer_name']) ?> · <?= e($pedido['zone_name'] ?: 'Zona sin definir') ?> · <?= e(fecha_hora($pedido['created_at'])) ?></p>
        <ol class="mt-6 grid grid-cols-4 gap-2 text-center">
          <?php foreach (Order::timeline($pedido['status']) as $p): ?>
            <li class="flex flex-col items-center gap-2"><span class="inline-flex size-14 items-center justify-center rounded-full <?= $p['hecho'] ? 'bg-turquesa-500 text-white' : 'bg-slate-100 text-slate-400' ?> <?= $p['actual'] ? 'ring-4 ring-naranja-400' : '' ?>"><?= icono($p['icono'], 'size-6') ?></span><span class="text-xs font-bold <?= $p['hecho'] ? 'text-ciruela-900' : 'text-slate-400' ?>"><?= e($p['etiqueta']) ?></span></li>
          <?php endforeach; ?>
        </ol>
        <?php if ($pedido['status'] === 'cancelado'): ?><p class="mt-4 rounded-xl bg-rose-50 p-3 text-sm font-bold text-rose-700">Este pedido fue cancelado.</p><?php endif; ?>
        <ul class="mt-6 divide-y divide-slate-100 rounded-2xl bg-slate-50 text-sm"><?php foreach ($pedido['items'] as $i): ?><li class="flex justify-between gap-3 px-4 py-3"><span><?= (int)$i['quantity'] ?> × <?= e($i['product_name']) ?></span><span><?= dinero($i['total']) ?></span></li><?php endforeach; ?><li class="flex justify-between px-4 py-3 font-extrabold"><span>Total</span><span><?= dinero($pedido['total_amount']) ?></span></li></ul>
      </div>
    <?php elseif ($buscado): ?>
      <div class="rounded-3xl border-2 border-dashed border-rose-300 bg-white p-10 text-center"><?= icono('circle-alert', 'mx-auto size-12 text-rose-500') ?><h2 class="mt-3 font-display text-xl font-extrabold text-ciruela-900">No encontramos ese pedido</h2><p class="mt-1 text-slate-600">Revisa que el número y el teléfono sean los de tu compra.</p></div>
    <?php else: ?>
      <div class="rounded-3xl border-2 border-dashed border-violeta-600/30 bg-white p-10 text-center"><svg class="mx-auto size-28" aria-hidden="true"><use href="#flexi"/></svg><h2 class="mt-3 font-display text-xl font-extrabold text-ciruela-900">Escribe tus datos para ver el estado</h2><p class="mt-1 text-slate-600">Para probar usa un pedido de ejemplo (TF-EJ-0001) con su teléfono, que ves en el panel del personal.</p></div>
    <?php endif; ?>
  </section>
</div>
