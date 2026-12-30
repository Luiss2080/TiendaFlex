<section class="relative overflow-hidden bg-white py-20 fondo-ondas" id="destacados">
  <?php $deco = 'c'; include __DIR__ . '/../partials/deco.php'; ?>
  <div class="relative z-10 mx-auto max-w-7xl px-4">
    <?php $icono_sec = 'star'; $etiqueta = 'Los más pedidos'; $titulo = 'Favoritos de'; $resalte = 'esta semana'; $texto = 'Etiquetas colgantes con lo que más se llevan nuestros clientes.'; include __DIR__ . '/../partials/seccion_titulo.php'; ?>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($destacados as $p) { include __DIR__ . '/../partials/producto_card.php'; } ?>
    </div>
    <p class="mt-10 text-center"><a href="<?= View::url('tienda') ?>" class="inline-flex items-center gap-2 rounded-2xl border-2 border-ciruela-900 bg-white px-7 py-3.5 font-extrabold text-ciruela-900 transition hover:-translate-y-0.5 hover:bg-ciruela-900 hover:text-white">Ver todo el catálogo <?= icono('arrow-right', 'size-5') ?></a></p>
  </div>
</section>
