<section class="mx-auto max-w-7xl px-4 py-20" id="categorias">
  <?php $etiqueta = 'Categorías'; $titulo = 'Todo lo que necesitas,'; $resalte = 'a tu medida'; $texto = 'Cinco estantes con productos elegidos para el clima y el ritmo de Santa Cruz.'; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    <?php $paleta = ['violeta' => 'bg-violeta-600 text-white hover:shadow-violeta-600/40', 'naranja' => 'bg-naranja-500 text-ciruela-950 hover:shadow-naranja-500/40', 'turquesa' => 'bg-turquesa-500 text-ciruela-950 hover:shadow-turquesa-500/40'];
    foreach ($categorias as $c): ?>
      <a href="<?= View::url('tienda/categoria/' . $c['slug']) ?>" class="revelar group relative flex min-h-56 flex-col justify-between overflow-hidden rounded-3xl p-5 shadow-lg transition duration-300 hover:-translate-y-2 hover:shadow-2xl <?= $paleta[$c['color']] ?? $paleta['violeta'] ?>">
        <span class="absolute -right-8 -top-8 size-32 rounded-full border-[14px] border-white/20 transition duration-500 group-hover:scale-125" aria-hidden="true"></span>
        <span class="relative inline-flex size-14 items-center justify-center rounded-2xl bg-white/25 ring-2 ring-white/40"><?= icono($c['icon'], 'size-8') ?></span>
        <span class="relative">
          <span class="block font-display text-xl font-extrabold leading-tight"><?= e($c['name']) ?></span>
          <span class="mt-1 block text-sm font-semibold opacity-90"><?= (int)$c['products_count'] ?> productos</span>
          <span class="mt-3 inline-flex items-center gap-1 text-sm font-extrabold">Explorar <?= icono('arrow-right', 'size-4 transition group-hover:translate-x-1') ?></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
