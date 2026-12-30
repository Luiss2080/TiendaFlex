<?php
$enlaces = [['/', 'Inicio', 'home'], ['/tienda', 'Tienda', 'store'], ['/tienda?oferta=1', 'Ofertas', 'percent'], ['/seguimiento', 'Seguir pedido', 'route'], ['/nosotros', 'Nosotros', 'users'], ['/contacto', 'Contacto', 'mail']];
$oferta = !empty($_GET['oferta']);
$activo = function ($h) use ($ruta, $oferta) {
    if ($h === '/') {
        return $ruta === '/';
    }
    if (strpos($h, 'oferta') !== false) {
        return strpos($ruta, '/tienda') === 0 && $oferta;
    }
    if ($h === '/tienda') {
        return strpos($ruta, '/tienda') === 0 && !$oferta;
    }
    return strpos($ruta, strtok($h, '?')) === 0;
};
?>
<div class="bg-ciruela-900 text-xs font-semibold text-violeta-100 sm:text-sm">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-2">
    <p class="flex items-center gap-2"><?= icono('truck', 'size-4 shrink-0 text-naranja-400') ?><span><span class="hidden sm:inline">Entrega flex en Santa Cruz:</span> pide antes de las 18:00 y recibe hoy</span></p>
    <p class="hidden items-center gap-4 md:flex"><span class="inline-flex items-center gap-1.5"><?= icono('clock', 'size-4 text-turquesa-400') ?>Lun–Sáb 9:00–19:00</span>
      <a href="<?= e(whatsapp_url('Hola TiendaFlex')) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 hover:text-white"><?= icono('whatsapp', 'size-4 text-turquesa-400') ?>+591 70000001</a></p>
  </div>
</div>
<header class="sticky top-0 z-50 border-b-4 border-naranja-500 bg-crema/90 backdrop-blur-md">
  <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3">
    <button type="button" data-menu-abrir class="inline-flex size-11 items-center justify-center rounded-2xl bg-white text-ciruela-900 shadow lg:hidden" aria-label="Abrir menú" aria-expanded="false" aria-controls="menu-movil"><?= icono('menu', 'size-6') ?></button>
    <?php include __DIR__ . '/../partials/logo.php'; ?>
    <nav class="mx-auto hidden items-center gap-1 lg:flex" aria-label="Principal">
      <?php foreach ($enlaces as $e): ?>
        <a href="<?= View::url($e[0]) ?>" class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-bold transition <?= $activo($e[0]) ? 'bg-ciruela-900 text-white' : 'text-ciruela-900 hover:bg-violeta-100' ?>"><?= icono($e[2], 'size-4') . e($e[1]) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="ml-auto flex items-center gap-2">
      <div class="relative" data-buscador>
        <button type="button" data-buscar-abrir class="inline-flex size-11 items-center justify-center rounded-2xl bg-white text-ciruela-900 shadow hover:bg-violeta-100" aria-label="Buscar productos"><?= icono('search', 'size-5') ?></button>
        <div data-buscar-panel class="oculto absolute right-0 top-14 z-50 w-[min(92vw,26rem)] rounded-3xl border-2 border-ciruela-900/10 bg-white p-3 shadow-2xl">
          <form action="<?= View::url('tienda') ?>" method="get" role="search" class="flex items-center gap-2 rounded-2xl bg-violeta-50 px-3">
            <?= icono('search', 'size-5 text-violeta-600') ?>
            <input type="search" name="q" data-buscar-entrada autocomplete="off" placeholder="Buscar poleras, termos, audífonos…" class="w-full bg-transparent py-3 text-sm font-semibold outline-none placeholder:text-slate-500" aria-label="Buscar en la tienda">
          </form>
          <ul data-buscar-lista class="mt-2 max-h-80 space-y-1 overflow-auto"></ul>
        </div>
      </div>
      <a href="<?= View::url('carrito') ?>" class="relative inline-flex h-11 items-center gap-2 rounded-2xl bg-violeta-600 px-4 text-sm font-extrabold text-white shadow-md transition hover:bg-naranja-500" aria-label="Carrito, <?= (int)$cartCount ?> artículos">
        <?= icono('shopping-cart', 'size-5') ?><span class="hidden sm:inline">Carrito</span>
        <span data-carrito-contador class="inline-flex min-w-6 items-center justify-center rounded-full bg-white px-1.5 text-xs font-extrabold text-ciruela-900"><?= (int)$cartCount ?></span>
      </a>
      <a href="<?= View::url($usuario ? 'panel' : 'login') ?>" class="hidden h-11 items-center gap-2 rounded-2xl border-2 border-ciruela-900 px-4 text-sm font-extrabold text-ciruela-900 transition hover:bg-ciruela-900 hover:text-white md:inline-flex"><?= icono($usuario ? 'layout-dashboard' : 'log-in', 'size-4') . ($usuario ? 'Panel' : 'Ingresar') ?></a>
    </div>
  </div>
  <div id="menu-movil" class="oculto border-t border-ciruela-900/10 bg-crema px-4 pb-4 lg:hidden">
    <nav class="grid gap-1 pt-3" aria-label="Móvil">
      <?php foreach ($enlaces as $e): ?>
        <a href="<?= View::url($e[0]) ?>" class="inline-flex items-center gap-3 rounded-2xl px-4 py-3 text-base font-bold <?= $activo($e[0]) ? 'bg-ciruela-900 text-white' : 'bg-white text-ciruela-900' ?>"><?= icono($e[2], 'size-5') . e($e[1]) ?></a>
      <?php endforeach; ?>
      <a href="<?= View::url($usuario ? 'panel' : 'login') ?>" class="inline-flex items-center gap-3 rounded-2xl border-2 border-ciruela-900 px-4 py-3 text-base font-extrabold text-ciruela-900"><?= icono('log-in', 'size-5') . ($usuario ? 'Ir al panel' : 'Ingresar al panel') ?></a>
    </nav>
  </div>
</header>
