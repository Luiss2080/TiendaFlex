<?php include __DIR__ . "/../partials/nav_datos.php";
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
    <div class="flex items-center gap-3">
      <a href="<?= e(whatsapp_url('Hola TiendaFlex')) ?>" target="_blank" rel="noopener" class="hidden items-center gap-1.5 whitespace-nowrap hover:text-white md:inline-flex"><?= icono('whatsapp', 'size-4 text-turquesa-400') ?>+591 70000001</a>
      <?php $redes_clase = 'hidden sm:inline-flex size-7 rounded-lg hover:text-naranja-400'; include __DIR__ . '/../partials/redes.php'; ?>
    </div>
  </div>
</div>
<header id="cabecera" data-s="0" class="group/h sticky top-0 z-50 border-b-4 border-naranja-500 bg-crema/90 backdrop-blur-md transition-shadow data-[s=1]:shadow-xl data-[s=1]:shadow-ciruela-900/15">
  <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 transition-all group-data-[s=1]/h:py-1.5">
    <button type="button" data-menu-abrir class="inline-flex size-11 items-center justify-center rounded-2xl bg-white text-ciruela-900 shadow lg:hidden" aria-label="Abrir menú" aria-expanded="false" aria-controls="menu-movil"><?= icono('menu', 'size-6') ?></button>
    <?php include __DIR__ . '/../partials/logo.php'; ?>
    <nav class="mx-auto hidden items-center gap-0.5 lg:flex" aria-label="Principal">
      <?php include __DIR__ . '/../partials/nav_tienda.php'; ?>
      <a href="<?= View::url('/tienda?oferta=1') ?>" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-2 text-sm font-bold transition xl:px-4 <?= $activo('/tienda?oferta=1') ? 'bg-ciruela-900 text-white' : 'text-naranja-600 hover:bg-naranja-100' ?>"><?= icono('percent', 'size-4') ?>Ofertas</a>
      <?php foreach ($nav_grupos as $gid => $g) { include __DIR__ . '/../partials/nav_grupo.php'; } ?>
    </nav>
    <div class="ml-auto flex items-center gap-2">
      <a href="<?= View::url('/#flex-hora') ?>" class="hidden h-11 items-center gap-2 whitespace-nowrap rounded-2xl bg-naranja-500 px-4 text-sm font-extrabold text-white shadow-lg shadow-naranja-500/30 transition hover:-translate-y-0.5 hover:bg-naranja-600 xl:inline-flex"><?= icono('clock', 'size-4') ?>Calcular envío</a>
      <div class="relative" data-buscador>
        <button type="button" data-buscar-abrir class="inline-flex size-11 items-center justify-center rounded-2xl bg-white text-ciruela-900 shadow hover:bg-violeta-100" aria-label="Buscar productos" title="Buscar (Ctrl K)" aria-keyshortcuts="Control+K"><?= icono('search', 'size-5') ?></button>
        <div data-buscar-panel class="oculto absolute right-0 top-14 z-50 w-[min(92vw,26rem)] rounded-3xl border-2 border-ciruela-900/10 bg-white p-3 shadow-2xl">
          <form action="<?= View::url('tienda') ?>" method="get" role="search" class="flex items-center gap-2 rounded-2xl bg-violeta-50 px-3"><?= icono('search', 'size-5 text-violeta-600') ?>
            <input type="search" name="q" data-buscar-entrada autocomplete="off" placeholder="Buscar poleras, termos, audífonos…" class="w-full bg-transparent py-3 text-sm font-semibold outline-none placeholder:text-slate-500" aria-label="Buscar en la tienda"></form>
          <ul data-buscar-lista class="mt-2 max-h-80 space-y-1 overflow-auto"></ul>
        </div>
      </div>
      <a href="<?= View::url('carrito') ?>" class="relative inline-flex h-11 items-center gap-2 rounded-2xl bg-violeta-600 px-4 text-sm font-extrabold text-white shadow-md transition hover:bg-naranja-500" aria-label="Carrito, <?= (int)$cartCount ?> artículos"><?= icono('shopping-cart', 'size-5') ?><span class="hidden sm:inline">Carrito</span>
        <span data-carrito-contador class="inline-flex min-w-6 items-center justify-center rounded-full bg-white px-1.5 text-xs font-extrabold text-ciruela-900"><?= (int)$cartCount ?></span></a>
      <div class="relative hidden md:block" data-cuenta-menu>
        <button type="button" data-cuenta-boton aria-expanded="false" aria-haspopup="true" class="relative inline-flex size-11 items-center justify-center rounded-full border-2 border-ciruela-900 bg-white text-ciruela-900 transition hover:bg-ciruela-900 hover:text-white" aria-label="<?= $usuario ? 'Mi cuenta de ' . e(explode(' ', (string)($usuario['name'] ?? 'personal'))[0]) : 'Ingreso del personal y mi cuenta' ?>"><?= icono('user', 'size-5') ?><?php if ($usuario): ?><span class="absolute -right-0.5 -top-0.5 size-3.5 rounded-full border-2 border-white bg-emerald-500" aria-hidden="true"></span><?php endif; ?></button>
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
</header>
<?php include __DIR__ . '/../partials/menu_movil.php'; ?>
