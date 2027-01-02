<?php /* Aviso de cookies. Arranca oculto; pie.js lo muestra si todavía no se aceptó. */ ?>
<div data-cookies class="oculto animate-entrar fixed inset-x-3 bottom-24 z-[60] mx-auto flex max-w-xl items-center gap-3 rounded-3xl bg-white p-3 text-left text-sm text-tinta shadow-2xl ring-2 ring-violeta-600/30 sm:bottom-4 sm:p-4" role="region" aria-label="Aviso de cookies">
  <span class="hidden size-12 shrink-0 animate-resorte sm:inline-flex items-center justify-center rounded-2xl bg-naranja-100 text-naranja-600"><?= icono('cookie', 'size-6') ?></span>
  <p class="flex-1 font-semibold">Usamos una cookie de sesión para tu carrito. Sin publicidad ni rastreo. <a href="<?= View::url('legal/cookies') ?>" class="font-bold text-violeta-700 underline">Ver detalle</a></p>
  <button type="button" data-cookies-aceptar class="rounded-2xl bg-violeta-600 px-4 py-2.5 font-extrabold text-white hover:bg-naranja-500">Entendido</button>
</div>
