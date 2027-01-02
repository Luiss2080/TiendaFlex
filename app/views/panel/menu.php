<aside id="menu-lateral" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-gradient-to-b from-ciruela-900 via-ciruela-950 to-ciruela-900 text-white shadow-2xl transition-[transform,width] duration-300 lg:translate-x-0" aria-label="Menú del panel">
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
    <a href="<?= $pu ?>" title="Resumen" class="flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-extrabold transition <?= $actual === 'dashboard' ? 'bg-naranja-500 text-white shadow-lg shadow-naranja-500/30' : 'text-white hover:bg-white/10' ?>"><span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl <?= $actual === 'dashboard' ? 'bg-white/20' : 'bg-white/10 text-turquesa-400' ?>"><?= icono('layout-dashboard', 'size-5') ?></span><span class="txt">Resumen</span></a>
    <?php $tonos = ['ventas' => ['from-naranja-400 to-naranja-600', 'bg-naranja-500', 'border-naranja-400'], 'catalogo' => ['from-turquesa-400 to-turquesa-700', 'bg-turquesa-600', 'border-turquesa-400'], 'comunicacion' => ['from-violeta-500 to-violeta-700', 'bg-violeta-600', 'border-violeta-500'], 'sistema' => ['from-naranja-400 to-violeta-700', 'bg-violeta-600', 'border-violeta-500']];
    foreach ($menu as $clave => $g): $tono = $tonos[$clave] ?? $tonos['comunicacion'];
      $abierto = in_array($actual, array_column($g['items'], 'slug'), true); ?>
      <section class="group/g rounded-2xl bg-white/[.07] ring-1 ring-white/10 transition hover:bg-white/10" data-grupo="<?= e($clave) ?>" data-abierto="<?= $abierto ? '1' : '0' ?>">
        <button type="button" data-grupo-boton title="<?= e($g['nombre']) ?>" class="flex w-full items-center gap-3 px-3 py-3 text-left" aria-expanded="<?= $abierto ? 'true' : 'false' ?>">
          <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br <?= $tono[0] ?> text-white shadow-lg transition duration-300 group-hover/g:-rotate-6 group-hover/g:scale-110"><?= icono($g['icono'], 'size-5') ?></span>
          <span class="txt min-w-0 flex-1 leading-tight"><span class="block font-display text-sm font-extrabold uppercase tracking-wide text-white"><?= e($g['nombre']) ?></span><span class="block truncate text-xs text-white/60"><?= e($g['detalle']) ?></span></span>
          <span class="txt rounded-full <?= $tono[1] ?> px-2 py-0.5 text-xs font-extrabold text-white"><?= count($g['items']) ?></span>
          <?= icono('chevron-down', 'txt size-4 text-white/60 transition [[aria-expanded=true]_&]:rotate-180') ?>
        </button>
        <ul data-grupo-lista class="<?= $abierto ? '' : 'oculto ' ?>relative ml-5 space-y-1 border-l-2 border-dotted border-white/25 pb-3 pl-3 pr-2">
          <?php foreach ($g['items'] as $it): $on = $actual === $it['slug']; ?>
            <li class="relative"><?php if ($on): ?><span class="absolute -left-[1.05rem] top-1/2 size-2.5 -translate-y-1/2 rounded-full bg-turquesa-400 ring-4 ring-turquesa-400/30 motion-safe:animate-pulse" aria-hidden="true"></span><?php endif; ?>
              <a href="<?= View::url('panel/m/' . $it['slug']) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="flex items-center gap-2.5 rounded-xl border-2 px-2 py-1.5 text-sm font-bold transition <?= $on ? $tono[2] . ' bg-white text-ciruela-900 shadow-md' : 'border-transparent text-white/85 hover:translate-x-1 hover:bg-white/10' ?>"><span class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg <?= $on ? $tono[1] . ' text-white' : 'bg-white/10 text-white/80' ?>"><?= icono($it['icono'], 'size-4') ?></span><span class="flex-1 truncate"><?= e($it['etiqueta']) ?></span><span class="rounded-full px-2 py-0.5 text-xs font-extrabold <?= $on ? $tono[1] . ' text-white' : 'bg-white/15 text-white' ?>"><?= (int)$it['total'] ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
  </nav>
  <div class="border-t border-white/10 p-3">
    <div class="txt mb-3 text-center"><p class="mb-1.5 text-xs font-extrabold uppercase tracking-widest text-white/60">Síguenos <span class="font-semibold normal-case tracking-normal">(de ejemplo)</span></p><?php $redes_clase = 'size-9 bg-white/10 text-white hover:-translate-y-0.5 hover:bg-naranja-500'; include __DIR__ . '/../partials/redes.php'; ?></div>
    <div class="flex items-center gap-3 rounded-2xl bg-white p-3 text-ciruela-900">
      <span class="relative shrink-0"><?= Celda::avatar($yo['name'] ?? 'Usuario') ?><span class="absolute -bottom-0.5 -right-0.5 size-3.5 rounded-full bg-emerald-500 ring-2 ring-white" title="En línea" aria-label="En línea"></span></span>
      <span class="txt min-w-0 leading-tight"><strong class="block truncate text-sm text-ciruela-900"><?= e($yo['name'] ?? 'Usuario') ?></strong><span class="block truncate text-xs text-slate-500"><?= e($yo['email'] ?? '') ?></span><span class="mt-1 inline-block"><?= pastilla('rol', $rol) ?></span></span>
    </div>
    <form method="post" action="<?= View::url('logout') ?>" class="mt-2"><input type="hidden" name="csrf_token" value="<?= e(View::csrf()) ?>">
      <button class="flex w-full items-center justify-center gap-2 rounded-2xl bg-white/10 py-3 text-sm font-extrabold text-white ring-1 ring-white/20 transition hover:bg-rose-600" title="Cerrar sesión"><?= icono('log-out', 'size-4') ?><span class="txt">Cerrar sesión</span><?= icono('arrow-right', 'txt size-4') ?></button></form>
  </div>
</aside>
