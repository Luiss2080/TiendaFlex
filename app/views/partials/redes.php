<?php
/* Redes sociales de ejemplo (TikTok, WhatsApp, Instagram, Facebook y X) con icono de marca.
   $redes_clase: tamaño y estilo del botón. Perfiles de ejemplo, sin cuenta real. */
$redes_clase = $redes_clase ?? 'size-11 bg-white/10 text-white hover:bg-naranja-500';
$redes = [['tiktok', 'TikTok', 'https://www.tiktok.com/'], ['whatsapp', 'WhatsApp', whatsapp_url('Hola TiendaFlex')], ['instagram', 'Instagram', 'https://www.instagram.com/'], ['facebook', 'Facebook', 'https://www.facebook.com/'], ['red-x', 'X', 'https://x.com/'], ['youtube', 'YouTube', 'https://www.youtube.com/']]; ?>
<ul class="flex flex-wrap items-center justify-center gap-2.5" aria-label="Redes sociales (perfiles de ejemplo)">
  <?php foreach ($redes as $r): ?>
    <li><a href="<?= e($r[2]) ?>" target="_blank" rel="noopener noreferrer" title="<?= e($r[1]) ?> (perfil de ejemplo)" class="inline-flex items-center justify-center rounded-2xl transition duration-300 hover:-translate-y-1 hover:rotate-6 <?= $redes_clase ?>" aria-label="<?= e($r[1]) ?> (perfil de ejemplo, abre en otra pestaña)"><?= icono($r[0], 'size-5') ?></a></li>
  <?php endforeach; ?>
</ul>
<?php unset($redes_clase); ?>
