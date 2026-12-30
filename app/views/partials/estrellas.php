<?php $n = (float)($nota ?? 0); ?>
<span class="inline-flex items-center gap-0.5 text-naranja-500" role="img" aria-label="<?= $n > 0 ? e(number_format($n, 1, ',', '')) . ' de 5 estrellas' : 'Sin reseñas todavía' ?>">
  <?php for ($i = 1; $i <= 5; $i++): ?>
    <svg class="size-4 <?= $i <= round($n) ? 'fill-current' : 'fill-none text-slate-300' ?>" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4 6.1 20.5l1.2-6.5L2.5 9.4l6.6-.9z"/></svg>
  <?php endfor; ?>
</span>
