<?php $roles = ['admin' => ['key-round', 'Administrador'], 'ventas' => ['receipt', 'Ventas'], 'almacen' => ['boxes', 'Almacén']]; ?>
<main class="grid min-h-screen bg-ciruela-950 text-white lg:grid-cols-[1.1fr_1fr]">
  <section class="relative isolate hidden flex-col items-center overflow-hidden bg-gradient-to-br from-ciruela-950 via-ciruela-900 to-violeta-700 px-12 pb-16 pt-6 text-center fondo-anillos lg:flex" aria-label="Lo que encuentras en el panel">
    <div class="patron-vivo pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
    <div class="absolute right-2 top-16 scale-75 max-xl:hidden" aria-hidden="true"><?php $icono = "shield-check"; include __DIR__ . "/../panel/ilustracion.php"; ?></div>
    <div class="flex w-full items-center justify-between"><?php $oscuro = true; include __DIR__ . "/../partials/logo.php"; ?><a href="<?= View::url("/") ?>" class="inline-flex h-11 items-center gap-2 rounded-full border border-white/35 bg-ciruela-950/50 px-5 text-sm font-semibold backdrop-blur-sm transition hover:bg-naranja-500 hover:text-white"><?= icono("arrow-left", "size-4") ?>Ir a la tienda</a></div>
    <div class="my-auto w-full max-w-2xl py-8">
      <p class="animate-entrar text-sm font-semibold uppercase tracking-[0.2em] text-naranja-400">Tu espacio TiendaFlex</p>
      <p class="mt-4 font-display text-6xl font-extrabold leading-[1.02] tracking-tight xl:text-7xl"><span class="block animate-entrar">Qué bueno</span><span class="block animate-entrar text-turquesa-400">verte.</span></p>
      <ul class="mt-9 grid grid-cols-3 gap-3">
        <?php foreach ([["receipt", "Pedidos", "Cada compra, de punta a punta.", "bg-violeta-600"], ["boxes", "Catálogo", "Stock, precios y marcas al día.", "bg-naranja-500"], ["users", "Clientes", "Quién compra y cuánto.", "bg-turquesa-600"]] as $v): ?>
          <li class="group rounded-3xl border border-white/20 bg-ciruela-950/70 p-4 backdrop-blur-md transition duration-300 hover:-translate-y-1.5 hover:border-naranja-400"><span class="mx-auto flex size-12 items-center justify-center rounded-2xl <?= $v[3] ?> text-white transition group-hover:-rotate-6 group-hover:scale-110"><?= icono($v[0], "size-6") ?></span><span class="mt-3 block font-display text-lg font-bold"><?= $v[1] ?></span><span class="mt-1 block text-sm text-white/85"><?= $v[2] ?></span></li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-8 font-semibold">Síguenos <span class="text-xs font-normal text-white/60">(perfiles de ejemplo)</span></p>
      <div class="mt-3"><?php $redes_clase = "size-12 bg-white/10 text-white hover:bg-naranja-500"; include __DIR__ . "/../partials/redes.php"; ?></div>
    </div>
  </section>
  <section class="relative isolate flex items-center justify-center overflow-hidden bg-gradient-to-br from-violeta-700 via-ciruela-900 to-ciruela-950 px-4 py-10 fondo-anillos">
  <div class="w-full max-w-md animate-entrar">
    <div class="mb-6 flex justify-center lg:hidden"><?php $oscuro = true; include __DIR__ . "/../partials/logo.php"; ?></div>
    <div class="rounded-[2rem] bg-white p-7 text-tinta shadow-2xl ring-4 ring-white/20 sm:p-9">
      <div class="text-center">
        <svg class="mx-auto size-20 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg>
        <h1 class="font-display text-2xl font-extrabold text-ciruela-900">Panel del <span class="text-violeta-600">personal</span></h1>
        <p class="mt-1 text-sm text-slate-600">Ingresa para gestionar pedidos, productos y clientes.</p>
      </div>
      <?php if (Session::hasFlash('error')): ?><p role="alert" class="mt-4 flex items-center gap-2 rounded-xl bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700"><?= icono('circle-alert', 'size-5 shrink-0') . e(Session::flash('error')) ?></p><?php endif; ?>
      <?php if ($rapido): ?>
        <div class="mt-5 text-center"><p class="text-xs font-extrabold uppercase tracking-widest text-slate-500">Acceso rápido por rol <span class="text-naranja-600">· solo desarrollo</span></p>
          <div class="mt-2 grid grid-cols-3 gap-2">
            <?php foreach ($rapido as $r): ?><button type="button" data-rapido data-correo="<?= e($r['correo']) ?>" data-clave="<?= e($r['clave']) ?>" class="flex flex-col items-center gap-1 rounded-2xl border-2 border-violeta-100 bg-violeta-50 px-2 py-3 text-xs font-extrabold text-ciruela-900 transition hover:border-violeta-600"><?= icono($roles[$r['rol']][0], 'size-6 text-violeta-600') . e($roles[$r['rol']][1]) ?></button><?php endforeach; ?>
          </div></div>
      <?php endif; ?>
      <form method="post" action="<?= View::url('login') ?>" class="mt-5 space-y-4">
        <input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>">
        <div><label for="correo" class="mb-1 block text-center text-sm font-bold">Correo</label><div class="relative"><span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-violeta-600"><?= icono('mail', 'size-5') ?></span><input id="correo" name="email" type="email" required autocomplete="username" class="w-full rounded-xl border-2 border-slate-200 px-12 py-3 text-center text-sm font-semibold outline-none focus:border-violeta-600"></div></div>
        <div><label for="clave" class="mb-1 block text-center text-sm font-bold">Contraseña</label><div class="relative"><span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-violeta-600"><?= icono('lock', 'size-5') ?></span><input id="clave" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border-2 border-slate-200 px-12 py-3 text-center text-sm font-semibold outline-none focus:border-violeta-600"><button type="button" aria-label="Mostrar contraseña" aria-pressed="false" onclick="var i=document.getElementById('clave'),v=i.type==='password';i.type=v?'text':'password';this.setAttribute('aria-pressed',v);this.querySelector('.o1').classList.toggle('hidden',v);this.querySelector('.o2').classList.toggle('hidden',!v)" class="absolute right-2 top-1/2 inline-flex size-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 hover:bg-violeta-50"><span class="o1"><?= icono('eye', 'size-5') ?></span><span class="o2 hidden"><?= icono('eye-off', 'size-5') ?></span></button></div></div>
        <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-violeta-600 py-3.5 font-extrabold text-white transition hover:bg-naranja-500"><?= icono('log-in', 'size-5') ?>Ingresar</button>
      </form>
      <p class="mt-5 text-center text-sm"><a href="<?= View::url('/') ?>" class="inline-flex items-center gap-1.5 font-bold text-violeta-700 hover:underline"><?= icono('arrow-left', 'size-4') ?>Volver a la tienda</a></p>
    </div>
    <div class="mt-6 text-center text-white lg:hidden"><p class="mb-2 text-sm font-semibold">Síguenos <span class="text-xs font-normal text-white/70">(perfiles de ejemplo)</span></p><?php $redes_clase = 'size-11 bg-white/10 text-white hover:bg-naranja-500'; include __DIR__ . '/../partials/redes.php'; ?></div>
  </div>
  </section>
</main>
