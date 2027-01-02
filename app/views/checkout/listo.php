<div class="mx-auto max-w-3xl px-4 py-14">
  <div class="rounded-3xl bg-white p-8 text-center shadow-xl ring-2 ring-turquesa-500/40 sm:p-12">
    <svg class="mx-auto size-28 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg>
    <h1 class="mt-2 font-display text-3xl font-extrabold text-ciruela-900">¡Pedido <span class="text-violeta-600">recibido</span>!</h1>
    <p class="mt-2 text-slate-600">Guarda tu número para seguirlo: <strong class="whitespace-nowrap rounded-lg bg-naranja-100 px-2 py-1 text-naranja-600"><?= e($pedido['order_number']) ?></strong></p>
    <?php if ($ventana): ?><p class="mt-3 inline-flex items-center gap-2 rounded-2xl bg-turquesa-100 px-4 py-2 font-bold text-turquesa-700"><?= icono('clock', 'size-5') ?>Entrega estimada: <?= e($ventana['etiqueta']) ?></p><?php endif; ?>
    <div class="mt-6 flex flex-wrap justify-center gap-2"><?= pastilla('pedido', $pedido['status']) . pastilla('pago', $pedido['payment_status']) . pastilla('metodo', $pedido['payment_method']) ?></div>
    <ul class="mt-6 divide-y divide-slate-100 rounded-2xl bg-slate-50 text-left text-sm">
      <?php foreach ($pedido['items'] as $i): ?><li class="flex justify-between gap-3 px-4 py-3"><span><?= (int)$i['quantity'] ?> × <?= e($i['product_name']) ?></span><span><?= dinero($i['total']) ?></span></li><?php endforeach; ?>
      <?php if ($pedido['discount_amount'] > 0): ?><li class="flex justify-between px-4 py-3 font-bold text-turquesa-700"><span>Combo Resorte</span><span>−<?= dinero($pedido['discount_amount']) ?></span></li><?php endif; ?>
      <li class="flex justify-between px-4 py-3"><span>Envío · <?= e($pedido['zone_name']) ?></span><span><?= dinero($pedido['shipping_amount']) ?></span></li>
      <li class="flex justify-between px-4 py-3 font-display text-lg font-extrabold text-ciruela-900"><span>Total</span><span><?= dinero($pedido['total_amount']) ?></span></li>
    </ul>
    <p class="mt-4 text-xs text-slate-500">Pago simulado: no se cobró dinero real.</p>
    <div class="mt-6 flex flex-wrap justify-center gap-3">
      <a href="<?= View::url('seguimiento?numero=' . urlencode($pedido['order_number'])) ?>" class="inline-flex items-center gap-2 rounded-2xl bg-violeta-600 px-6 py-3 font-extrabold text-white hover:bg-naranja-500"><?= icono('route', 'size-5') ?>Seguir mi pedido</a>
      <a href="<?= View::url('tienda') ?>" class="inline-flex items-center gap-2 rounded-2xl border-2 border-ciruela-900 px-6 py-3 font-extrabold text-ciruela-900 hover:bg-ciruela-900 hover:text-white">Seguir comprando</a>
    </div>
  </div>
</div>
