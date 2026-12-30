<?php
$base = View::url('panel/m/' . $m->slug);
$qs = function (array $extra = []) use ($q) { $x = array_filter(array_merge($q, $extra), fn($v) => $v !== '' && $v !== null); return $x ? '?' . http_build_query($x) : ''; };
$miga = [$m->etiqueta]; $icono = $m->icono; list($t1, $t2) = $m->titulo; $texto = $m->texto;
$boton = 'inline-flex h-11 items-center gap-2 rounded-2xl px-4 text-sm font-extrabold transition';
$acciones = ($m->puede['crear'] ? '<button type="button" data-nuevo class="' . $boton . ' bg-violeta-600 text-white shadow-md shadow-violeta-600/30 hover:bg-naranja-500">' . icono('plus', 'size-4') . 'Nuevo</button>' : '')
  . '<a href="' . $base . '/csv' . $qs() . '" class="' . $boton . ' border-2 border-ciruela-900/15 bg-white hover:bg-violeta-50">' . icono('download', 'size-4') . 'CSV</a>'
  . '<button type="button" onclick="window.print()" class="' . $boton . ' border-2 border-ciruela-900/15 bg-white hover:bg-violeta-50">' . icono('printer', 'size-4') . 'Imprimir</button>';
include __DIR__ . '/hero.php';
?>
<div class="mt-6"><?php include __DIR__ . '/cifras.php'; ?></div>

<section class="mt-6 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200 print:hidden">
  <h2 class="mb-3 flex items-center gap-2 font-display text-base font-extrabold text-ciruela-900"><?= icono('sliders-horizontal', 'size-5 text-violeta-600') ?>Control de <?= e(mb_strtolower($m->etiqueta)) ?></h2>
  <form method="get" action="<?= $base ?>" class="flex flex-wrap items-end gap-3">
    <?php if (!empty($q['tab'])): ?><input type="hidden" name="tab" value="<?= e($q['tab']) ?>"><?php endif; ?>
    <div class="min-w-48 flex-1"><label for="fq" class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500">Buscar</label>
      <div class="flex items-center gap-2 rounded-xl border-2 border-slate-200 px-3 focus-within:border-violeta-600"><?= icono('search', 'size-4 text-slate-400') ?><input id="fq" name="q" value="<?= e($q['q'] ?? '') ?>" placeholder="Escribe para buscar" class="w-full bg-transparent py-2.5 text-sm font-semibold outline-none"></div></div>
    <?php foreach ($filtros as $f): ?>
      <div class="min-w-40"><label for="f-<?= e($f['name']) ?>" class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500"><?= e($f['label']) ?></label>
        <select id="f-<?= e($f['name']) ?>" name="<?= e($f['name']) ?>" class="w-full rounded-xl border-2 border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-violeta-600"><option value="">Todos</option>
          <?php foreach ($f['opciones'] as $o): ?><option value="<?= e($o[0]) ?>" <?= (string)($q[$f['name']] ?? '') === (string)$o[0] ? 'selected' : '' ?>><?= e($o[1]) ?></option><?php endforeach; ?></select></div>
    <?php endforeach; ?>
    <div><label for="fpor" class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500">Filas</label>
      <select id="fpor" name="por" class="rounded-xl border-2 border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold outline-none focus:border-violeta-600"><?php foreach ([10, 25, 50] as $n): ?><option <?= $res['por'] === $n ? 'selected' : '' ?>><?= $n ?></option><?php endforeach; ?></select></div>
    <button class="<?= $boton ?> bg-ciruela-900 text-white hover:bg-violeta-600"><?= icono('filter', 'size-4') ?>Filtrar</button>
    <a href="<?= $base ?>" class="<?= $boton ?> text-slate-600 hover:bg-slate-100"><?= icono('refresh-cw', 'size-4') ?>Limpiar</a>
  </form>
</section>

<section class="mt-6 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">
  <?php if ($m->tabs): $tabActual = (string)($q['tab'] ?? ''); ?>
    <div class="flex flex-wrap gap-2 border-b border-slate-100 p-4 print:hidden" role="tablist" aria-label="Estados">
      <?php $tabs = array_merge([['', 'Todos', 'list-checks']], $m->tabs['opciones']); foreach ($tabs as $t): $on = $tabActual === (string)$t[0]; ?>
        <a role="tab" aria-selected="<?= $on ? 'true' : 'false' ?>" href="<?= $base . $qs(['tab' => $t[0], 'pagina' => '']) ?>" class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-extrabold transition <?= $on ? 'bg-violeta-600 text-white shadow' : 'bg-slate-100 text-slate-700 hover:bg-violeta-100' ?>"><?= icono($t[2] ?? 'tag', 'size-4') . e($t[1]) ?><span class="rounded-full px-2 py-0.5 text-xs <?= $on ? 'bg-white/25' : 'bg-white text-slate-600' ?>"><?= (int)($conteos[(string)$t[0]] ?? 0) ?></span></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if (!$res['filas']): ?>
    <div class="p-12 text-center"><svg class="mx-auto size-28" aria-hidden="true"><use href="#flexi"/></svg>
      <h3 class="mt-2 font-display text-lg font-extrabold text-ciruela-900">No hay resultados para mostrar</h3><p class="mt-1 text-slate-600">Cambia los filtros o la búsqueda<?= $m->puede['crear'] ? ' o crea un registro nuevo' : '' ?>.</p>
      <div class="mt-4 flex justify-center gap-2"><a href="<?= $base ?>" class="<?= $boton ?> border-2 border-ciruela-900/15 hover:bg-violeta-50">Quitar filtros</a><?php if ($m->puede['crear']): ?><button type="button" data-nuevo class="<?= $boton ?> bg-violeta-600 text-white hover:bg-naranja-500"><?= icono('plus', 'size-4') ?>Nuevo</button><?php endif; ?></div></div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[760px] text-center text-sm">
        <thead class="bg-violeta-50 text-xs uppercase tracking-wider text-ciruela-900"><tr>
          <?php foreach ($m->columnas as $c): ?><th scope="col" class="px-3 py-3.5"><span class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap"><?= icono($c['icono'], 'size-4 text-violeta-600') . e($c['label']) ?></span></th><?php endforeach; ?>
          <th scope="col" class="px-3 py-3.5 print:hidden"><span class="inline-flex items-center gap-1.5"><?= icono('more-horizontal', 'size-4 text-violeta-600') ?>Acciones</span></th></tr></thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($res['filas'] as $f): ?>
            <tr class="transition hover:bg-violeta-50/50" data-fila="<?= (int)$f['id'] ?>">
              <?php foreach ($m->columnas as $c): ?><td class="px-3 py-3 align-middle"><div class="flex justify-center"><?= Celda::render($c['tipo'], $f[$c['key']] ?? null, $f, $c) ?></div></td><?php endforeach; ?>
              <td class="px-3 py-3 print:hidden"><div class="flex justify-center gap-1.5">
                <button type="button" data-ver="<?= (int)$f['id'] ?>" class="inline-flex size-9 items-center justify-center rounded-xl bg-turquesa-100 text-turquesa-700 transition hover:bg-turquesa-500 hover:text-white" aria-label="Ver detalle" title="Ver"><?= icono('eye', 'size-4') ?></button>
                <?php if ($m->puede['editar']): ?><button type="button" data-editar="<?= (int)$f['id'] ?>" class="inline-flex size-9 items-center justify-center rounded-xl bg-violeta-100 text-violeta-700 transition hover:bg-violeta-600 hover:text-white" aria-label="Editar" title="Editar"><?= icono('pencil', 'size-4') ?></button><?php endif; ?>
                <?php if ($m->puede['borrar']): ?><button type="button" data-borrar="<?= (int)$f['id'] ?>" data-nombre="<?= e(strip_tags((string)($f[$m->ver['titulo']] ?? 'este registro'))) ?>" class="inline-flex size-9 items-center justify-center rounded-xl bg-rose-100 text-rose-700 transition hover:bg-rose-600 hover:text-white" aria-label="Borrar" title="Borrar"><?= icono('trash-2', 'size-4') ?></button><?php endif; ?>
              </div></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 p-4 text-sm print:hidden">
      <?php $desde = ($res['pagina'] - 1) * $res['por'] + 1; ?>
      <p class="font-semibold text-slate-600">Mostrando <strong><?= $desde ?>–<?= $desde + count($res['filas']) - 1 ?></strong> de <strong><?= (int)$res['total'] ?></strong></p>
      <nav class="flex flex-wrap items-center gap-1.5" aria-label="Paginación">
        <?php for ($i = 1; $i <= $res['ultima']; $i++): if ($res['ultima'] > 7 && $i !== 1 && $i !== $res['ultima'] && abs($i - $res['pagina']) > 1) { if (abs($i - $res['pagina']) === 2) echo '<span class="px-1 text-slate-400">…</span>'; continue; } ?>
          <a href="<?= $base . $qs(['pagina' => $i]) ?>" <?= $i === $res['pagina'] ? 'aria-current="page"' : '' ?> class="inline-flex size-10 items-center justify-center rounded-xl font-extrabold <?= $i === $res['pagina'] ? 'bg-ciruela-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-violeta-100' ?>"><?= $i ?></a>
        <?php endfor; ?>
      </nav>
    </footer>
  <?php endif; ?>
</section>
<script type="application/json" id="modulo-cfg"><?= json_encode(['slug' => $m->slug, 'etiqueta' => $m->etiqueta, 'color' => $m->color, 'campos' => $camposJs, 'puede' => $m->puede], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
