<?php $roles = ['admin' => ['key-round', 'Administrador'], 'ventas' => ['receipt', 'Ventas'], 'almacen' => ['boxes', 'Almacén']]; ?>
<main class="relative grid min-h-screen place-items-center overflow-hidden bg-gradient-to-br from-ciruela-950 via-ciruela-900 to-violeta-700 px-4 py-10 fondo-anillos">
  <div class="w-full max-w-md animate-entrar">
    <div class="mb-6 flex justify-center"><?php $oscuro = true; include __DIR__ . '/../partials/logo.php'; ?></div>
    <div class="rounded-[2rem] bg-white p-7 shadow-2xl ring-4 ring-white/20 sm:p-9">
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
        <div><label for="correo" class="mb-1 block text-center text-sm font-bold">Correo</label><input id="correo" name="email" type="email" required autocomplete="username" class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-center text-sm font-semibold outline-none focus:border-violeta-600"></div>
        <div><label for="clave" class="mb-1 block text-center text-sm font-bold">Contraseña</label><input id="clave" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-center text-sm font-semibold outline-none focus:border-violeta-600"></div>
        <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-violeta-600 py-3.5 font-extrabold text-white transition hover:bg-naranja-500"><?= icono('log-in', 'size-5') ?>Ingresar</button>
      </form>
      <p class="mt-5 text-center text-sm"><a href="<?= View::url('/') ?>" class="inline-flex items-center gap-1.5 font-bold text-violeta-700 hover:underline"><?= icono('arrow-left', 'size-4') ?>Volver a la tienda</a></p>
    </div>
  </div>
</main>
