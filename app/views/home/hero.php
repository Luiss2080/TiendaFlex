<section class="relative overflow-hidden bg-gradient-to-br from-ciruela-950 via-ciruela-900 to-violeta-700 text-white fondo-anillos">
  <div class="mx-auto grid min-h-[calc(100svh-7.5rem)] max-w-7xl items-center gap-10 px-4 pb-20 pt-12 lg:grid-cols-2 lg:pb-28 lg:pt-16">
    <div class="animate-entrar text-center">
      <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-turquesa-400 ring-1 ring-white/20"><?= icono('map-pin', 'size-4') ?>Santa Cruz de la Sierra · entrega flex</p>
      <h1 class="mt-5 font-display text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl">Compra hoy,<br><span class="relative inline-block text-naranja-400">recibe hoy<svg class="absolute -bottom-2 left-0 w-full text-turquesa-400" viewBox="0 0 200 12" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" aria-hidden="true"><path d="M3 9c20-10 30 6 48-2s30-6 48 0 30 6 48-2 28-4 50 1"/></svg></span>.</h1>
      <p class="mx-auto mt-6 max-w-lg text-lg text-violeta-100">Moda, calzado, hogar y tecnología con envío por anillos y una ventana de entrega que sí se cumple.</p>
      <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="<?= View::url('tienda') ?>" class="inline-flex items-center gap-2 rounded-2xl bg-naranja-500 px-7 py-4 text-base font-extrabold text-white shadow-xl shadow-naranja-500/30 transition hover:-translate-y-0.5 hover:bg-naranja-400"><?= icono('shopping-bag', 'size-5') ?>Ver la tienda</a>
        <a href="#flex-hora" class="inline-flex items-center gap-2 rounded-2xl border-2 border-white/40 px-7 py-4 text-base font-extrabold text-white transition hover:-translate-y-0.5 hover:bg-white/10"><?= icono('clock', 'size-5') ?>Calcular mi envío</a>
      </div>
      <dl class="mx-auto mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-white/15 pt-6">
        <?php foreach ([[count($zonas), 'zonas de entrega', 'navigation'], [array_sum(array_column($categorias, 'products_count')), 'productos listos', 'package'], ['60', 'min. desde el centro', 'clock']] as $d): ?>
          <div><dt class="flex items-center gap-1.5 text-xs text-violeta-100"><?= icono($d[2], 'size-4 text-turquesa-400') . e($d[1]) ?></dt><dd class="font-display text-3xl font-extrabold"><?= e($d[0]) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
    <div class="animate-entrar [animation-delay:.15s]"><?php include __DIR__ . '/../partials/hero_escena.php'; ?></div>
  </div>
  <div class="absolute inset-x-0 bottom-0 h-8 bg-crema" style="clip-path: polygon(0 100%,0 60%,4% 20%,8% 60%,12% 20%,16% 60%,20% 20%,24% 60%,28% 20%,32% 60%,36% 20%,40% 60%,44% 20%,48% 60%,52% 20%,56% 60%,60% 20%,64% 60%,68% 20%,72% 60%,76% 20%,80% 60%,84% 20%,88% 60%,92% 20%,96% 60%,100% 20%,100% 100%)" aria-hidden="true"></div>
</section>
