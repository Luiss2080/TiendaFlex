<aside id="menu-lateral" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-white shadow-xl ring-1 ring-slate-200 transition-transform duration-300 lg:translate-x-0" aria-label="Menú del panel">
  <div class="p-3">
    <a href="<?= $pu ?>" class="relative flex items-center gap-3 overflow-hidden rounded-3xl bg-gradient-to-br from-ciruela-900 to-violeta-700 p-4 text-white fondo-anillos">
      <svg class="size-12 shrink-0" aria-hidden="true"><use href="#logo-flex"/></svg>
      <span class="leading-tight"><span class="block font-display text-lg font-extrabold">Tienda<span class="text-naranja-400">Flex</span></span><span class="text-xs font-semibold text-violeta-100">Panel de gestión</span></span>
    </a>
  </div>
  <nav class="flex-1 space-y-2 overflow-y-auto px-3 pb-3" aria-label="Módulos">
    <a href="<?= $pu ?>" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold <?= $actual === 'dashboard' ? 'bg-violeta-600 text-white shadow-md shadow-violeta-600/30' : 'text-ciruela-900 hover:bg-violeta-50' ?>"><?= icono('layout-dashboard', 'size-5') ?>Resumen</a>
    <?php foreach ($menu as $clave => $g):
      $abierto = in_array($actual, array_column($g['items'], 'slug'), true); ?>
      <section class="rounded-2xl border border-slate-200 bg-white" data-grupo="<?= e($clave) ?>" data-abierto="<?= $abierto ? '1' : '0' ?>">
        <button type="button" data-grupo-boton class="flex w-full items-center gap-3 px-3 py-3 text-left" aria-expanded="<?= $abierto ? 'true' : 'false' ?>">
          <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-violeta-100 text-violeta-700"><?= icono($g['icono'], 'size-5') ?></span>
          <span class="min-w-0 flex-1 leading-tight"><span class="block font-display text-sm font-extrabold text-ciruela-900"><?= e($g['nombre']) ?></span><span class="block truncate text-xs text-slate-500"><?= e($g['detalle']) ?></span></span>
          <span class="rounded-full bg-naranja-100 px-2 py-0.5 text-xs font-extrabold text-naranja-600"><?= count($g['items']) ?></span>
          <?= icono('chevron-down', 'size-4 text-slate-400 transition [[aria-expanded=true]_&]:rotate-180') ?>
        </button>
        <ul data-grupo-lista class="<?= $abierto ? '' : 'oculto ' ?>ml-8 space-y-0.5 border-l-2 border-dotted border-violeta-200 pb-3 pl-3 pr-2">
          <?php foreach ($g['items'] as $it): $on = $actual === $it['slug']; ?>
            <li><a href="<?= View::url('panel/m/' . $it['slug']) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-bold <?= $on ? 'bg-violeta-600 text-white shadow' : 'text-slate-700 hover:bg-violeta-50' ?>"><?= icono($it['icono'], 'size-4') ?><span class="flex-1 truncate"><?= e($it['etiqueta']) ?></span><span class="rounded-full px-2 py-0.5 text-xs font-extrabold <?= $on ? 'bg-white/25' : 'bg-slate-100 text-slate-600' ?>"><?= (int)$it['total'] ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
  </nav>
  <div class="border-t border-slate-200 p-3">
    <div class="flex items-center gap-3 rounded-2xl bg-violeta-50 p-3">
      <?= Celda::persona($yo['name'] ?? 'Usuario', $yo['email'] ?? '') ?>
    </div>
    <div class="mt-2 flex items-center justify-between gap-2 px-1"><?= pastilla('rol', $rol) ?></div>
    <form method="post" action="<?= View::url('logout') ?>" class="mt-2"><input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>">
      <button class="flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-rose-200 py-2.5 text-sm font-extrabold text-rose-700 transition hover:bg-rose-50"><?= icono('log-out', 'size-4') ?>Cerrar sesión</button></form>
  </div>
</aside>
