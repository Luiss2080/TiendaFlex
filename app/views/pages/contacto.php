<?php $icono = 'mail'; $titulo = 'Hablemos,'; $resalte = 'escríbenos'; $texto = 'Respondemos en menos de un día hábil'; $miga = [['Contacto', null]]; include __DIR__ . '/../partials/cabecera_pagina.php';
$v = fn($k) => e($viejo[$k] ?? ''); $campo = fn($k) => isset($errores[$k]) ? '<p class="mt-1 text-xs font-bold text-rose-600">' . e($errores[$k]) . '</p>' : '';
$cls = 'w-full text-center rounded-xl border-2 border-slate-200 px-3.5 py-3 text-sm font-semibold outline-none focus:border-violeta-600'; ?>
<section class="relative overflow-hidden fondo-ondas"><?php $deco = "a"; include __DIR__ . "/../partials/deco.php"; ?>
<div class="relative z-10 mx-auto grid max-w-6xl gap-8 px-4 py-14 lg:grid-cols-[1fr_1.3fr]">
  <div class="space-y-4">
    <?php foreach ([['whatsapp', 'WhatsApp', '+591 70000001', whatsapp_url('Hola TiendaFlex'), 'bg-[#25D366] text-ciruela-950'], ['mail', 'Correo', 'hola@tiendaflex.example', 'mailto:hola@tiendaflex.example', 'bg-violeta-600 text-white'], ['map-pin', 'Tienda', 'Av. San Martín 1230, Equipetrol (ejemplo)', null, 'bg-naranja-500 text-ciruela-950'], ['clock', 'Horario', 'Lunes a sábado, 9:00 a 19:00', null, 'bg-turquesa-500 text-ciruela-950']] as $c): ?>
      <div class="flex flex-col items-center gap-2 rounded-3xl p-5 text-center transition hover:-translate-y-1 <?= $c[4] ?>"><span class="inline-flex size-12 shrink-0 items-center justify-center rounded-2xl bg-white/25"><?= icono($c[0], 'size-6') ?></span><div class="min-w-0 text-center"><p class="text-xs font-extrabold uppercase tracking-wider opacity-80"><?= e($c[1]) ?></p><?= $c[3] ? '<a href="' . e($c[3]) . '" class="break-words font-bold hover:underline">' . e($c[2]) . '</a>' : '<p class="font-bold">' . e($c[2]) . '</p>' ?></div></div>
    <?php endforeach; ?>
  </div>
  <form method="post" action="<?= View::url('contacto') ?>" class="space-y-4 rounded-3xl border-2 border-ciruela-900/10 bg-white p-6" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>">
    <div class="grid gap-4 sm:grid-cols-2">
      <div><label for="k-n" class="mb-1 block text-center text-sm font-bold">Nombre</label><input id="k-n" name="name" value="<?= $v('name') ?>" class="<?= $cls ?>"><?= $campo('name') ?></div>
      <div><label for="k-t" class="mb-1 block text-center text-sm font-bold">Teléfono</label><input id="k-t" name="phone" value="<?= $v('phone') ?>" class="<?= $cls ?>"></div>
    </div>
    <div><label for="k-e" class="mb-1 block text-center text-sm font-bold">Correo</label><input id="k-e" name="email" type="email" value="<?= $v('email') ?>" class="<?= $cls ?>"><?= $campo('email') ?></div>
    <div><label for="k-a" class="mb-1 block text-center text-sm font-bold">Asunto</label><input id="k-a" name="subject" value="<?= $v('subject') ?>" class="<?= $cls ?>"><?= $campo('subject') ?></div>
    <div><label for="k-m" class="mb-1 block text-center text-sm font-bold">Mensaje</label><textarea id="k-m" name="message" rows="5" class="<?= $cls ?>"><?= $v('message') ?></textarea><?= $campo('message') ?></div>
    <button class="mx-auto flex items-center gap-2 rounded-2xl bg-violeta-600 px-7 py-3.5 font-extrabold text-white hover:bg-naranja-500"><?= icono('send', 'size-5') ?>Enviar mensaje</button>
  </form>
</div>
</section>
