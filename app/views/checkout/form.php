<?php $icono = 'credit-card'; $titulo = 'Finalizar'; $resalte = 'compra'; $texto = 'Pago simulado, sin cobro real'; $miga = [['Carrito', View::url('carrito')], ['Checkout', null]]; include __DIR__ . '/../partials/cabecera_pagina.php';
$v = fn($k, $d = '') => e($viejo[$k] ?? $d);
$campo = fn($k) => isset($errores[$k]) ? '<p class="mt-1 text-xs font-bold text-rose-600">' . e($errores[$k]) . '</p>' : '';
$cls = 'w-full rounded-xl border-2 border-slate-200 bg-white px-3.5 py-3 text-sm font-semibold outline-none focus:border-violeta-600';
?>
<form method="post" action="<?= View::url('checkout') ?>" class="mx-auto grid max-w-7xl gap-8 px-4 py-10 lg:grid-cols-[1fr_24rem]" novalidate>
  <input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>">
  <div class="space-y-6">
    <section class="rounded-3xl border-2 border-ciruela-900/10 bg-white p-6">
      <h2 class="mb-4 flex items-center justify-center gap-2 font-display text-lg font-extrabold text-ciruela-900"><?= icono('user', 'size-5 text-violeta-600') ?>Tus datos</h2>
      <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="mb-1 block text-sm font-bold" for="c-n">Nombre completo</label><input id="c-n" name="name" value="<?= $v('name') ?>" class="<?= $cls ?>" autocomplete="name"><?= $campo('name') ?></div>
        <div><label class="mb-1 block text-sm font-bold" for="c-t">Teléfono</label><input id="c-t" name="phone" value="<?= $v('phone') ?>" placeholder="+591 70000000" class="<?= $cls ?>" autocomplete="tel"><?= $campo('phone') ?></div>
        <div class="sm:col-span-2"><label class="mb-1 block text-sm font-bold" for="c-e">Correo (opcional)</label><input id="c-e" name="email" type="email" value="<?= $v('email') ?>" class="<?= $cls ?>" autocomplete="email"><?= $campo('email') ?></div>
      </div>
    </section>
    <section class="rounded-3xl border-2 border-ciruela-900/10 bg-white p-6">
      <h2 class="mb-4 flex items-center justify-center gap-2 font-display text-lg font-extrabold text-ciruela-900"><?= icono('map-pin', 'size-5 text-naranja-500') ?>Entrega</h2>
      <div class="grid gap-4">
        <div><label class="mb-1 block text-sm font-bold" for="c-z">Zona</label>
          <select id="c-z" name="zone_id" class="<?= $cls ?>"><option value="">Elige tu zona…</option><?php foreach ($zonas as $z): $sel = ($viejo['zone_id'] ?? ($zona['id'] ?? 0)) == $z['id']; ?><option value="<?= (int)$z['id'] ?>" <?= $sel ? 'selected' : '' ?>><?= e($z['name']) ?> — <?= e(dinero_txt($z['price'])) ?></option><?php endforeach; ?></select><?= $campo('zone_id') ?></div>
        <div><label class="mb-1 block text-sm font-bold" for="c-d">Dirección y referencia</label><input id="c-d" name="address" value="<?= $v('address') ?>" placeholder="Calle, número y una referencia" class="<?= $cls ?>"><?= $campo('address') ?></div>
        <div><label class="mb-1 block text-sm font-bold" for="c-o">Notas (opcional)</label><input id="c-o" name="notes" value="<?= $v('notes') ?>" class="<?= $cls ?>"></div>
      </div>
    </section>
    <section class="rounded-3xl border-2 border-ciruela-900/10 bg-white p-6">
      <h2 class="mb-1 flex items-center justify-center gap-2 font-display text-lg font-extrabold text-ciruela-900"><?= icono('wallet', 'size-5 text-turquesa-600') ?>Forma de pago <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs text-amber-800">Simulado</span></h2>
      <p class="mb-4 text-sm text-slate-600">Nada de esto cobra dinero real: es una demostración.</p>
      <div class="grid gap-3 sm:grid-cols-3">
        <?php foreach (['qr_simulado' => ['qr-code', 'QR simulado'], 'tarjeta_simulada' => ['credit-card', 'Tarjeta simulada'], 'contra_entrega' => ['banknote', 'Contra entrega']] as $k => $m): ?>
          <label class="flex cursor-pointer flex-col items-center gap-2 rounded-2xl border-2 border-slate-200 p-4 text-center text-sm font-bold has-[:checked]:border-violeta-600 has-[:checked]:bg-violeta-50"><input type="radio" name="payment_method" value="<?= $k ?>" class="sr-only" <?= ($viejo['payment_method'] ?? 'qr_simulado') === $k ? 'checked' : '' ?>><?= icono($m[0], 'size-7 text-violeta-600') . e($m[1]) ?></label>
        <?php endforeach; ?>
      </div><?= $campo('payment_method') ?>
    </section>
  </div>
  <aside class="h-fit space-y-3 rounded-3xl bg-ciruela-900 p-6 text-white lg:sticky lg:top-28">
    <h2 class="text-center font-display text-xl font-extrabold">Tu pedido</h2>
    <ul class="space-y-2 text-sm"><?php foreach ($resumen['lineas'] as $l): ?><li class="flex justify-between gap-3"><span><?= (int)$l['quantity'] ?> × <?= e($l['product']['name']) ?></span><span><?= dinero($l['total']) ?></span></li><?php endforeach; ?></ul>
    <dl class="space-y-2 border-t border-white/15 pt-3 text-sm"><div class="flex justify-between"><dt>Subtotal</dt><dd><?= dinero($resumen['subtotal']) ?></dd></div><?php if ($resumen['descuento'] > 0): ?><div class="flex justify-between font-bold text-turquesa-400"><dt>Combo Resorte</dt><dd>−<?= dinero($resumen['descuento']) ?></dd></div><?php endif; ?><div class="flex justify-between"><dt>Envío (según zona)</dt><dd><?= $resumen['beneficios']['envio_gratis'] ? 'Gratis' : ($zona ? dinero($resumen['envio']) : 'Al elegir zona') ?></dd></div></dl>
    <button class="flex w-full items-center justify-center gap-2 rounded-2xl bg-naranja-500 py-4 font-extrabold text-white hover:bg-naranja-400"><?= icono('badge-check', 'size-5') ?>Confirmar pedido</button>
  </aside>
</form>
