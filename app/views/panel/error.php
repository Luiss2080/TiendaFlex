<div class="mx-auto max-w-md rounded-3xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200">
  <svg class="mx-auto size-28" aria-hidden="true"><use href="#flexi"/></svg>
  <h1 class="mt-2 font-display text-2xl font-extrabold text-ciruela-900"><?= e($title) ?></h1>
  <p class="mt-1 text-slate-600"><?= e($mensaje) ?></p>
  <a href="<?= View::url('panel') ?>" class="mt-5 inline-flex items-center gap-2 rounded-2xl bg-violeta-600 px-6 py-3 font-extrabold text-white hover:bg-naranja-500"><?= icono('layout-dashboard', 'size-5') ?>Volver al resumen</a>
</div>
