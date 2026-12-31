<aside id="menu-lateral" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-white shadow-xl ring-1 ring-slate-200 transition-[transform,width] duration-300 lg:translate-x-0" aria-label="Menú del panel">
  <div class="p-3">
    <div class="relative flex items-center gap-3 overflow-hidden rounded-3xl bg-gradient-to-br from-ciruela-900 to-violeta-700 p-3 text-white fondo-anillos">
      <a href="<?= $pu ?>" class="flex min-w-0 flex-1 items-center gap-3" aria-label="TiendaFlex, resumen del panel">
        <svg class="size-12 shrink-0" aria-hidden="true"><use href="#logo-flex"/></svg>
        <span class="txt leading-tight"><span class="block font-display text-lg font-extrabold">Tienda<span class="text-naranja-400">Flex</span></span><span class="text-xs font-semibold text-violeta-100">Centro de gestión</span></span>
      </a>
      <button type="button" data-plegar class="hidden size-9 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white transition hover:bg-white/30 lg:inline-flex" aria-label="Plegar o desplegar el menú" aria-pressed="false"><?= icono('panel-left-close', 'size-5') ?></button>
    </div>
  </div>
  <nav class="flex-1 space-y-2 overflow-y-auto px-3 pb-3" aria-label="Módulos">
    <a href="<?= $pu ?>" title="Resumen" class="flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-extrabold transition <?= $actual === 'dashboard' ? 'bg-violeta-600 text-white shadow-md shadow-violeta-600/30' : 'text-ciruela-900 hover:bg-violeta-50' ?>"><span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl <?= $actual === 'dashboard' ? 'bg-white/20' : 'bg-violeta-100 text-violeta-700' ?>"><?= icono('layout-dashboard', 'size-5') ?></span><span class="txt">Resumen</span></a>
    <?php foreach ($menu as $clave => $g):
      $abierto = in_array($actual, array_column($g['items'], 'slug'), true); ?>
      <section class="rounded-2xl border border-slate-200 bg-white" data-grupo="<?= e($clave) ?>" data-abierto="<?= $abierto ? '1' : '0' ?>">
        <button type="button" data-grupo-boton title="<?= e($g['nombre']) ?>" class="flex w-full items-center gap-3 px-3 py-3 text-left" aria-expanded="<?= $abierto ? 'true' : 'false' ?>">
          <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violeta-500 to-ciruela-800 text-white shadow-md shadow-violeta-600/30"><?= icono($g['icono'], 'size-5') ?></span>
          <span class="txt min-w-0 flex-1 leading-tight"><span class="block font-display text-sm font-extrabold uppercase tracking-wide text-ciruela-900"><?= e($g['nombre']) ?></span><span class="block truncate text-xs text-slate-500"><?= e($g['detalle']) ?></span></span>
          <span class="txt rounded-full bg-naranja-100 px-2 py-0.5 text-xs font-extrabold text-naranja-600"><?= count($g['items']) ?></span>
          <?= icono('chevron-down', 'txt size-4 text-slate-400 transition [[aria-expanded=true]_&]:rotate-180') ?>
        </button>
        <ul data-grupo-lista class="<?= $abierto ? '' : 'oculto ' ?>relative ml-5 space-y-1 border-l-2 border-dotted border-violeta-200 pb-3 pl-3 pr-2">
          <?php foreach ($g['items'] as $it): $on = $actual === $it['slug']; ?>
            <li class="relative"><?php if ($on): ?><span class="absolute -left-[1.05rem] top-1/2 size-2.5 -translate-y-1/2 rounded-full bg-turquesa-500 ring-4 ring-turquesa-100" aria-hidden="true"></span><?php endif; ?>
              <a href="<?= View::url('panel/m/' . $it['slug']) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="flex items-center gap-2.5 rounded-xl border-2 px-2 py-1.5 text-sm font-bold transition <?= $on ? 'border-violeta-600 bg-violeta-50 text-violeta-800' : 'border-transparent text-slate-700 hover:bg-violeta-50' ?>"><span class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg <?= $on ? 'bg-violeta-600 text-white' : 'bg-slate-100 text-slate-600' ?>"><?= icono($it['icono'], 'size-4') ?></span><span class="flex-1 truncate"><?= e($it['etiqueta']) ?></span><span class="rounded-full px-2 py-0.5 text-xs font-extrabold <?= $on ? 'bg-violeta-600 text-white' : 'bg-slate-100 text-slate-600' ?>"><?= (int)$it['total'] ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
  </nav>
  <div class="border-t border-slate-200 p-3">
    <div class="txt mb-3 text-center"><p class="mb-1.5 text-xs font-extrabold uppercase tracking-widest text-slate-500">Síguenos <span class="font-semibold normal-case tracking-normal">(de ejemplo)</span></p><?php $redes_clase = 'size-9 bg-violeta-100 text-violeta-700 hover:bg-naranja-500 hover:text-white'; include __DIR__ . '/../partials/redes.php'; ?></div>
    <div class="flex items-center gap-3 rounded-2xl bg-violeta-50 p-3">
      <span class="relative shrink-0"><?= Celda::avatar($yo['name'] ?? 'Usuario') ?><span class="absolute -bottom-0.5 -right-0.5 size-3.5 rounded-full bg-emerald-500 ring-2 ring-white" title="En línea" aria-label="En línea"></span></span>
      <span class="txt min-w-0 leading-tight"><strong class="block truncate text-sm text-ciruela-900"><?= e($yo['name'] ?? 'Usuario') ?></strong><span class="block truncate text-xs text-slate-500"><?= e($yo['email'] ?? '') ?></span><span class="mt-1 inline-block"><?= pastilla('rol', $rol) ?></span></span>
    </div>
    <form method="post" action="<?= View::url('logout') ?>" class="mt-2"><input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>">
      <button class="flex w-full items-center justify-center gap-2 rounded-2xl bg-ciruela-900 py-3 text-sm font-extrabold text-white transition hover:bg-rose-600" title="Cerrar sesión"><?= icono('log-out', 'size-4') ?><span class="txt">Cerrar sesión</span><?= icono('arrow-right', 'txt size-4') ?></button></form>
  </div>
</aside>
