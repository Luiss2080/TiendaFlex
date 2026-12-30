<section class="mx-auto max-w-7xl px-4 py-20" id="destacados">
  <?php $etiqueta = 'Los más pedidos'; $titulo = 'Favoritos de'; $resalte = 'esta semana'; $texto = 'Etiquetas colgantes con lo que más se llevan nuestros clientes.'; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
  <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($destacados as $p) { include __DIR__ . '/../partials/producto_card.php'; } ?>
  </div>
  <p class="mt-10 text-center"><a href="<?= View::url('tienda') ?>" class="inline-flex items-center gap-2 rounded-2xl border-2 border-ciruela-900 px-7 py-3.5 font-extrabold text-ciruela-900 transition hover:bg-ciruela-900 hover:text-white">Ver todo el catálogo <?= icono('arrow-right', 'size-5') ?></a></p>
</section>
