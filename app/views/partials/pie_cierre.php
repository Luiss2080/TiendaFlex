<?php /* Banda de cierre del pie: «completa la frase» que sigue por WhatsApp. Flexi se asoma sobre el campo. */
$ejemplos = ['una polera talla M', 'un regalo hasta Bs 200', 'zapatillas para correr', 'saber si llego hoy a mi zona', 'unos audífonos con buen sonido']; ?>
<div class="revelar grid items-center gap-x-12 gap-y-12 pb-8 pt-10 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:pb-10 lg:pt-14">
  <div class="text-center lg:text-left">
    <h2 class="text-balance font-display text-[1.9rem] font-extrabold leading-[1.1] text-white sm:text-[2.4rem]">Cuéntanos qué buscas.<br><span class="text-naranja-400">Lo armamos contigo.</span></h2>
    <p class="mt-3 text-[15px] leading-relaxed text-violeta-100">Completa la frase y seguimos la charla por WhatsApp.</p>
  </div>
  <form data-wa-form data-wa="<?= e(whatsapp_url('')) ?>" class="relative w-full pt-14">
    <span aria-hidden="true" class="pointer-events-none absolute right-8 top-0 z-0 h-14 w-24 overflow-hidden sm:right-14"><svg class="animate-flotar absolute left-0 top-0 size-24 transition duration-300" data-flexi-pie><use href="#flexi"/></svg></span>
    <div class="relative z-10 flex items-center gap-2 rounded-full border border-naranja-400/50 bg-ciruela-950 p-1.5 shadow-[0_0_40px_-12px_rgba(249,115,22,.55)] transition focus-within:border-turquesa-400 focus-within:shadow-[0_0_40px_-8px_rgba(45,212,191,.6)] sm:p-2">
      <label class="relative flex h-12 min-w-0 flex-1 items-center gap-1.5 pl-4 text-base font-semibold">
        <span class="shrink-0 font-extrabold text-naranja-400">Necesito</span>
        <span class="relative min-w-0 flex-1">
          <input type="text" maxlength="200" data-wa-texto aria-label="Necesito… cuéntanos qué" class="h-12 w-full border-0 bg-transparent text-base text-white outline-none">
          <span data-wa-ejemplo data-ejemplos="<?= e(json_encode($ejemplos, JSON_UNESCAPED_UNICODE)) ?>" aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 flex w-full items-center"><span class="truncate text-white/70"><?= e($ejemplos[0]) ?>…</span></span>
        </span>
      </label>
      <button type="submit" aria-label="Enviar por WhatsApp" class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-full bg-[#25D366] px-4 text-sm font-extrabold text-ciruela-950 transition hover:-translate-y-0.5 hover:bg-white active:scale-95 sm:px-6"><?= icono('whatsapp', 'size-5') ?><span class="hidden sm:inline">Enviar por WhatsApp</span></button>
    </div>
  </form>
</div>
