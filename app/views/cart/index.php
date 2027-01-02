<?php $icono = 'shopping-cart'; $titulo = 'Tu'; $resalte = 'carrito'; $texto = $resumen['unidades'] . ' artículos'; $miga = [['Carrito', null]]; include __DIR__ . '/../partials/cabecera_pagina.php'; ?>
<div class="mx-auto max-w-7xl px-4 py-10">
<?php if (!$resumen['lineas']): ?>
  <div class="mx-auto max-w-xl rounded-3xl border-2 border-dashed border-violeta-600/30 bg-white p-12 text-center">
    <svg class="mx-auto size-32" aria-hidden="true"><use href="#flexi"/></svg>
    <h2 class="mt-3 font-display text-2xl font-extrabold text-ciruela-900">Tu carrito está vacío</h2>
    <p class="mt-1 text-slate-600">Agrega algo de la tienda y verás aquí el costo de envío y la hora de llegada.</p>
    <a href="<?= View::url('tienda') ?>" class="mt-6 inline-flex items-center gap-2 rounded-2xl bg-violeta-600 px-7 py-3.5 font-extrabold text-white hover:bg-naranja-500"><?= icono('store', 'size-5') ?>Ir a la tienda</a>
  </div>
<?php else: ?>
  <?php $b = $resumen['beneficios']; include __DIR__ . '/../partials/beneficios.php'; ?>
  <div class="grid gap-8 lg:grid-cols-[1fr_24rem]">
    <ul class="space-y-3">
      <?php foreach ($resumen['lineas'] as $l): $p = $l['product']; ?>
        <li class="flex gap-4 rounded-3xl border-2 border-ciruela-900/10 bg-white p-4">
          <a href="<?= View::url('producto/' . $p['slug']) ?>" class="size-24 shrink-0 overflow-hidden rounded-2xl bg-violeta-50 sm:size-28"><img src="<?= View::asset($p['image']) ?>" alt="<?= e($p['name']) ?>" class="size-full object-cover"></a>
          <div class="flex min-w-0 flex-1 flex-col gap-2">
            <div class="flex items-start justify-between gap-2"><h3 class="font-display font-bold text-ciruela-900"><?= e($p['name']) ?></h3>
              <button type="button" data-quitar="<?= (int)$p['id'] ?>" class="rounded-xl p-2 text-rose-600 hover:bg-rose-50" aria-label="Quitar <?= e($p['name']) ?>"><?= icono('trash-2', 'size-5') ?></button></div>
            <p class="text-sm text-slate-500"><?= dinero($p['final_price']) ?> c/u</p>
            <div class="mt-auto flex items-center justify-between gap-2">
              <div data-qty data-id="<?= (int)$p['id'] ?>" class="inline-flex items-center rounded-xl border-2 border-ciruela-900/15">
                <button type="button" data-menos class="size-10 font-extrabold hover:text-naranja-500" aria-label="Menos">−</button>
                <input type="number" value="<?= (int)$l['quantity'] ?>" min="0" max="<?= min(20, (int)$p['stock']) ?>" class="w-10 bg-transparent text-center font-extrabold outline-none" aria-label="Cantidad">
                <button type="button" data-mas class="size-10 font-extrabold hover:text-naranja-500" aria-label="Más">+</button>
              </div>
              <strong class="font-display text-lg text-ciruela-900"><?= dinero($l['total']) ?></strong>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
    <aside class="h-fit space-y-4 rounded-3xl bg-ciruela-900 p-6 text-white lg:sticky lg:top-28">
      <h2 class="text-center font-display text-xl font-extrabold">Resumen</h2>
      <div>
        <label for="zona" class="mb-1.5 flex items-center gap-2 text-sm font-bold"><?= icono('map-pin', 'size-4 text-naranja-400') ?>Zona de entrega</label>
        <select id="zona" data-zona-carrito class="w-full rounded-xl border-2 border-white/20 bg-ciruela-950 px-3 py-3 text-sm font-bold text-white outline-none focus:border-turquesa-400">
          <option value="">Elige tu zona…</option>
          <?php foreach ($zonas as $z): ?><option value="<?= (int)$z['id'] ?>" <?= $zona && $zona['id'] == $z['id'] ? 'selected' : '' ?>><?= e($z['name']) ?> — <?= e(dinero_txt($z['price'])) ?></option><?php endforeach; ?>
        </select>
        <?php if ($zona): $v = FlexService::ventana(new DateTimeImmutable('now'), $zona['eta_minutes']); ?><p class="mt-2 flex items-center gap-2 text-sm font-bold text-turquesa-400"><?= icono('clock', 'size-4') . e($v['etiqueta']) ?></p><?php endif; ?>
      </div>
      <dl class="space-y-2 border-t border-white/15 pt-4 text-sm">
        <div class="flex justify-between"><dt>Subtotal</dt><dd><?= dinero($resumen['subtotal']) ?></dd></div>
        <?php if ($resumen['descuento'] > 0): ?><div class="flex justify-between font-bold text-turquesa-400"><dt>Combo Resorte</dt><dd>−<?= dinero($resumen['descuento']) ?></dd></div><?php endif; ?>
        <div class="flex justify-between"><dt>Envío</dt><dd><?= $resumen['beneficios']['envio_gratis'] ? 'Gratis' : ($zona ? dinero($resumen['envio']) : 'Elige tu zona') ?></dd></div>
        <div class="flex justify-between border-t border-white/15 pt-3 font-display text-xl font-extrabold"><dt>Total</dt><dd class="text-naranja-400"><?= dinero($resumen['total']) ?></dd></div>
      </dl>
      <a href="<?= View::url('checkout') ?>" class="flex items-center justify-center gap-2 rounded-2xl bg-naranja-500 py-4 text-base font-extrabold text-white transition hover:bg-naranja-400"><?= icono('credit-card', 'size-5') ?>Finalizar compra</a>
      <p class="text-center text-xs text-violeta-100">Pago simulado: no se cobra dinero real.</p>
    </aside>
  </div>
<?php endif; ?>
</div>
