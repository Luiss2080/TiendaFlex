<?php
$enlaces = [['/', 'Inicio', 'home'], ['/tienda?oferta=1', 'Ofertas', 'percent'], ['/#flex-hora', 'Flex Hora', 'clock'], ['/seguimiento', 'Seguir pedido', 'route'], ['/nosotros', 'Nosotros', 'users'], ['/contacto', 'Contacto', 'mail']];
$oferta = !empty($_GET['oferta']);
$activo = function ($h) use ($ruta, $oferta) {
    if ($h === '/') { return $ruta === '/'; }
    if (strpos($h, 'oferta') !== false) { return strpos($ruta, '/tienda') === 0 && $oferta; }
    if (strpos($h, '#') !== false) { return false; }
    return strpos($ruta, strtok($h, '?')) === 0;
};
$enTienda = strpos($ruta, '/tienda') === 0 && !$oferta;
$at = atencion_estado();
?>
<div class="relative overflow-hidden bg-ciruela-900 text-xs font-semibold text-violeta-100 sm:text-sm">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-2">
    <p class="flex items-center gap-2"><span class="size-2.5 shrink-0 rounded-full <?= $at['abierto'] ? 'bg-emerald-400 animate-pulsar' : 'bg-slate-400' ?>" aria-hidden="true"></span><span><?= e($at['texto']) ?></span></p>
    <p class="hidden items-center gap-2 lg:flex"><?= icono('truck', 'size-4 text-naranja-400') ?>Pide antes de las 18:00 y recibe hoy en Santa Cruz</p>
    <p class="flex items-center gap-3">
      <a href="<?= e(whatsapp_url('Hola TiendaFlex')) ?>" target="_blank" rel="noopener" class="hidden items-center gap-1.5 whitespace-nowrap hover:text-white md:inline-flex"><?= icono('whatsapp', 'size-4 text-turquesa-400') ?>+591 70000001</a>
      <?php foreach ([['facebook', 'Facebook', 'https://www.facebook.com/'], ['instagram', 'Instagram', 'https://www.instagram.com/'], ['tiktok', 'TikTok', 'https://www.tiktok.com/']] as $r): ?>
        <a href="<?= $r[2] ?>" target="_blank" rel="noopener noreferrer" class="hidden hover:text-naranja-400 sm:inline-flex" aria-label="<?= $r[1] ?> (otra pestaña)"><?= icono($r[0], 'size-4') ?></a>
      <?php endforeach; ?>
    </p>
  </div>
</div>
<header id="cabecera" data-s="0" class="group/h sticky top-0 z-50 border-b-4 border-naranja-500 bg-crema/90 backdrop-blur-md transition-shadow data-[s=1]:shadow-xl data-[s=1]:shadow-ciruela-900/15">
  <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 transition-all group-data-[s=1]/h:py-1.5">
    <button type="button" data-menu-abrir class="inline-flex size-11 items-center justify-center rounded-2xl bg-white text-ciruela-900 shadow lg:hidden" aria-label="Abrir menú" aria-expanded="false" aria-controls="menu-movil"><?= icono('menu', 'size-6') ?></button>
    <?php include __DIR__ . '/../partials/logo.php'; ?>
    <nav class="mx-auto hidden items-center gap-1 lg:flex" aria-label="Principal">
      <a href="<?= View::url('/') ?>" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-2 text-sm font-bold transition xl:px-4 <?= $activo('/') ? 'bg-ciruela-900 text-white' : 'text-ciruela-900 hover:bg-violeta-100' ?>"><?= icono('home', 'size-4') ?>Inicio</a>
      <div data-mega>
        <button type="button" data-mega-boton aria-expanded="false" aria-controls="mega-tienda" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-2 text-sm font-bold transition xl:px-4 <?= $enTienda ? 'bg-ciruela-900 text-white' : 'text-ciruela-900 hover:bg-violeta-100' ?>"><?= icono('store', 'size-4') ?>Tienda<?= icono('chevron-down', 'size-4 transition [[aria-expanded=true]_&]:rotate-180') ?></button>
        <div id="mega-tienda" data-mega-panel class="oculto absolute left-1/2 top-full z-50 w-[58rem] max-w-[calc(100vw-2rem)] -translate-x-1/2 pt-1">
          <div class="relative grid grid-cols-[1.5fr_1fr_1fr] gap-4 rounded-3xl border-2 border-ciruela-900/10 bg-white p-4 shadow-2xl animate-entrar">
            
            <ul class="grid grid-cols-2 gap-2">
              <?php foreach ($catsNav as $c): ?>
                <li><a href="<?= View::url('tienda/categoria/' . $c['slug']) ?>" class="group flex items-center gap-3 rounded-2xl p-3 transition hover:bg-violeta-50"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-violeta-100 text-violeta-700 transition group-hover:bg-violeta-600 group-hover:text-white"><?= icono($c['icon'], 'size-6') ?></span><span class="leading-tight"><strong class="block text-sm text-ciruela-900"><?= e($c['name']) ?></strong><span class="text-xs text-slate-500"><?= (int)$c['products_count'] ?> productos</span></span></a></li>
              <?php endforeach; ?>
              <li><a href="<?= View::url('tienda') ?>" class="flex h-full items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-violeta-600/40 p-3 text-sm font-extrabold text-violeta-700 hover:bg-violeta-50"><?= icono('arrow-right', 'size-4') ?>Ver todo</a></li>
            </ul>
            <div class="rounded-2xl bg-violeta-50 p-4 text-center"><p class="mb-3 flex items-center justify-center gap-2 font-display text-sm font-extrabold text-ciruela-900"><?= icono('badge-check', 'size-4 text-naranja-500') ?>Marcas</p>
              <ul class="space-y-1.5"><?php foreach ($marcasNav as $m): ?><li><a href="<?= View::url('tienda?q=' . rawurlencode($m['name'])) ?>" class="flex items-center justify-center gap-2 rounded-xl bg-white px-3 py-2 text-sm font-bold text-ciruela-900 transition hover:-translate-y-0.5 hover:bg-violeta-600 hover:text-white"><?= icono('tag', 'size-4') . e($m['name']) ?></a></li><?php endforeach; ?></ul></div>
            <a href="<?= View::url('/#flex-hora') ?>" class="relative flex flex-col items-center justify-center gap-2 overflow-hidden rounded-2xl bg-gradient-to-br from-ciruela-900 to-violeta-700 p-5 text-center text-white fondo-anillos">
              <svg class="size-20 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg>
              <strong class="font-display text-base">Flex Hora</strong><span class="text-xs text-violeta-100">Elige tu zona y mira a qué hora te llega.</span>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-naranja-500 px-3 py-1.5 text-xs font-extrabold"><?= icono('clock', 'size-3.5') ?>Calcular</span>
            </a>
          </div>
        </div>
      </div>
      <?php foreach (array_slice($enlaces, 1) as $e): ?>
        <a href="<?= View::url($e[0]) ?>" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-2 text-sm font-bold transition xl:px-4 <?= $activo($e[0]) ? 'bg-ciruela-900 text-white' : 'text-ciruela-900 hover:bg-violeta-100' ?>"><?= icono($e[2], 'size-4') . e($e[1]) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="ml-auto flex items-center gap-2">
      <div class="relative" data-buscador>
        <button type="button" data-buscar-abrir class="inline-flex size-11 items-center justify-center rounded-2xl bg-white text-ciruela-900 shadow hover:bg-violeta-100" aria-label="Buscar productos"><?= icono('search', 'size-5') ?></button>
        <div data-buscar-panel class="oculto absolute right-0 top-14 z-50 w-[min(92vw,26rem)] rounded-3xl border-2 border-ciruela-900/10 bg-white p-3 shadow-2xl">
          <form action="<?= View::url('tienda') ?>" method="get" role="search" class="flex items-center gap-2 rounded-2xl bg-violeta-50 px-3"><?= icono('search', 'size-5 text-violeta-600') ?>
            <input type="search" name="q" data-buscar-entrada autocomplete="off" placeholder="Buscar poleras, termos, audífonos…" class="w-full bg-transparent py-3 text-sm font-semibold outline-none placeholder:text-slate-500" aria-label="Buscar en la tienda"></form>
          <ul data-buscar-lista class="mt-2 max-h-80 space-y-1 overflow-auto"></ul>
        </div>
      </div>
      <a href="<?= View::url('carrito') ?>" class="relative inline-flex h-11 items-center gap-2 rounded-2xl bg-violeta-600 px-4 text-sm font-extrabold text-white shadow-md transition hover:bg-naranja-500" aria-label="Carrito, <?= (int)$cartCount ?> artículos"><?= icono('shopping-cart', 'size-5') ?><span class="hidden sm:inline">Carrito</span>
        <span data-carrito-contador class="inline-flex min-w-6 items-center justify-center rounded-full bg-white px-1.5 text-xs font-extrabold text-ciruela-900"><?= (int)$cartCount ?></span></a>
      <div class="relative hidden md:block" data-cuenta-menu>
        <button type="button" data-cuenta-boton aria-expanded="false" class="inline-flex h-11 items-center gap-2 rounded-2xl border-2 border-ciruela-900 px-4 text-sm font-extrabold text-ciruela-900 transition hover:bg-ciruela-900 hover:text-white"><?= icono("user", "size-4") ?><span class="hidden whitespace-nowrap 2xl:inline"><?= $usuario ? e(explode(" ", (string)($usuario["name"] ?? "Cuenta"))[0]) : "Mi cuenta" ?></span><span class="sr-only 2xl:hidden">Mi cuenta</span><?= icono('chevron-down', 'size-4') ?></button>
        <div data-cuenta-panel class="oculto absolute right-0 top-14 z-50 w-72 rounded-3xl border-2 border-ciruela-900/10 bg-white p-4 text-center shadow-2xl animate-entrar">
          <span class="mx-auto inline-flex size-12 items-center justify-center rounded-2xl bg-violeta-600 text-white"><?= icono('user', 'size-6') ?></span>
          <p class="mt-2 font-display text-sm font-extrabold text-ciruela-900"><?= $usuario ? e($usuario['name'] ?? 'Personal') : 'Hola, ¿qué buscas hoy?' ?></p>
          <ul class="mt-3 space-y-1.5 text-sm font-bold">
            <?php foreach ($usuario ? [['panel', 'Ir al panel', 'layout-dashboard'], ['seguimiento', 'Mi pedido', 'route']] : [['login', 'Iniciar sesión (personal)', 'log-in'], ['seguimiento', 'Seguir mi pedido', 'route'], ['carrito', 'Mi carrito', 'shopping-cart']] as $l): ?>
              <li><a href="<?= View::url($l[0]) ?>" class="flex items-center justify-center gap-2 rounded-xl bg-violeta-50 px-3 py-2.5 text-ciruela-900 transition hover:bg-violeta-600 hover:text-white"><?= icono($l[2], 'size-4') . e($l[1]) ?></a></li>
            <?php endforeach; ?>
            <?php if ($usuario): ?><li><form method="post" action="<?= View::url('logout') ?>"><input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>"><button class="flex w-full items-center justify-center gap-2 rounded-xl bg-rose-50 px-3 py-2.5 text-rose-700 transition hover:bg-rose-600 hover:text-white"><?= icono('log-out', 'size-4') ?>Cerrar sesión</button></form></li><?php endif; ?>
          </ul>
          <p class="mt-3 text-xs text-slate-500">Los pedidos se siguen con su número y tu teléfono.</p>
        </div>
      </div>
    </div>
  </div>
  <div id="menu-movil" class="oculto max-h-[75dvh] overflow-y-auto border-t border-ciruela-900/10 bg-crema px-4 pb-4 lg:hidden">
    <nav class="grid gap-1 pt-3" aria-label="Móvil">
      <a href="<?= View::url('/') ?>" class="inline-flex items-center gap-3 rounded-2xl px-4 py-3 text-base font-bold <?= $activo('/') ? 'bg-ciruela-900 text-white' : 'bg-white text-ciruela-900' ?>"><?= icono('home', 'size-5') ?>Inicio</a>
      <details class="rounded-2xl bg-white" <?= $enTienda ? 'open' : '' ?>><summary class="flex cursor-pointer list-none items-center gap-3 px-4 py-3 text-base font-bold text-ciruela-900 [&::-webkit-details-marker]:hidden"><?= icono('store', 'size-5') ?>Tienda<?= icono('chevron-down', 'ml-auto size-5') ?></summary>
        <ul class="grid gap-1 px-2 pb-2"><?php foreach ($catsNav as $c): ?><li><a href="<?= View::url('tienda/categoria/' . $c['slug']) ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-ciruela-900 hover:bg-violeta-50"><?= icono($c['icon'], 'size-5 text-violeta-600') . e($c['name']) ?><span class="ml-auto text-xs text-slate-500"><?= (int)$c['products_count'] ?></span></a></li><?php endforeach; ?><li><a href="<?= View::url('tienda') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-extrabold text-violeta-700"><?= icono('arrow-right', 'size-5') ?>Ver todo</a></li></ul></details>
      <?php foreach (array_slice($enlaces, 1) as $e): ?>
        <a href="<?= View::url($e[0]) ?>" class="inline-flex items-center gap-3 rounded-2xl px-4 py-3 text-base font-bold <?= $activo($e[0]) ? 'bg-ciruela-900 text-white' : 'bg-white text-ciruela-900' ?>"><?= icono($e[2], 'size-5') . e($e[1]) ?></a>
      <?php endforeach; ?>
      <a href="<?= View::url($usuario ? 'panel' : 'login') ?>" class="inline-flex items-center gap-3 rounded-2xl border-2 border-ciruela-900 px-4 py-3 text-base font-extrabold text-ciruela-900"><?= icono('log-in', 'size-5') . ($usuario ? 'Ir al panel' : 'Ingresar al panel') ?></a>
    </nav>
  </div>
</header>
