<?php /* Widget de Flexi: botón de la mascota (abajo a la izquierda), ventana de dos columnas y botón de WhatsApp (abajo a la derecha).
   La lógica vive en public/js/chat.js y las respuestas salen de /api/chat con datos reales. */
$wa = whatsapp_url('Hola TiendaFlex, quisiera ayuda con mi compra.'); ?>
<div id="flexi-chat" data-endpoint="<?= e(View::url('api/chat')) ?>">
  <div class="fixed bottom-3 left-3 z-[90] flex items-end gap-3 sm:bottom-5 sm:left-5" data-chat-boton-caja>
    <button type="button" data-chat-abrir class="group relative inline-flex size-16 shrink-0 items-center justify-center rounded-full bg-turquesa-400 text-white shadow-2xl shadow-ciruela-900/50 ring-4 ring-white transition duration-300 hover:scale-110 hover:bg-turquesa-500 animate-pulsar" aria-label="Abrir el chat con Flexi" aria-expanded="false" aria-controls="flexi-ventana">
      <span class="inline-flex size-12 items-center justify-center rounded-full bg-turquesa-100"><svg class="size-10 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg></span>
      <span class="absolute right-0 top-0 size-4 rounded-full border-[3px] border-white bg-emerald-500" aria-hidden="true"><span class="absolute inset-0 animate-ping rounded-full bg-emerald-400/70"></span></span>
      <span class="sr-only">Flexi está en línea</span>
    </button>
    <p data-chat-saludo class="oculto relative mb-1 max-w-[15rem] animate-entrar rounded-2xl rounded-bl-sm bg-white px-4 py-3 text-sm font-semibold leading-snug text-ciruela-900 shadow-2xl ring-1 ring-ciruela-900/10">
      <strong class="block font-display">¡Hola! Soy Flexi</strong>¿Te ayudo con tu compra, tu envío o un regalo?
      <button type="button" data-chat-saludo-cerrar class="absolute -right-2 -top-2 inline-flex size-6 items-center justify-center rounded-full bg-ciruela-900 text-white" aria-label="Cerrar el saludo"><?= icono('x', 'size-3.5') ?></button>
    </p>
  </div>

  <section id="flexi-ventana" data-chat-ventana role="dialog" aria-label="Chat con Flexi" aria-modal="false" class="oculto fixed inset-0 z-[95] flex flex-col overflow-hidden bg-ciruela-950 text-white md:inset-auto md:bottom-24 md:left-5 md:h-[min(640px,calc(100dvh-7rem))] md:w-[min(900px,calc(100vw-2.5rem))] md:origin-bottom-left md:animate-desplegar md:rounded-[1.75rem] md:border md:border-turquesa-400/40 md:shadow-[0_30px_80px_-20px_rgba(0,0,0,.9),0_0_60px_-20px_rgba(45,212,191,.45)]">
    <header class="relative flex shrink-0 items-center gap-3 border-b-4 border-naranja-500 bg-gradient-to-r from-ciruela-800 to-violeta-700 px-4 py-3">
      <span class="relative inline-flex size-12 shrink-0 items-center justify-center rounded-full bg-turquesa-100 ring-2 ring-white/40"><svg class="size-10" aria-hidden="true"><use href="#flexi"/></svg><span class="absolute -right-0.5 -top-0.5 size-3.5 rounded-full border-2 border-ciruela-800 bg-emerald-400" aria-hidden="true"></span></span>
      <div class="min-w-0 flex-1 leading-tight">
        <p class="font-display text-base font-extrabold">Flexi</p>
        <p class="flex items-center gap-1.5 text-xs font-semibold text-violeta-100"><span class="size-2 rounded-full bg-emerald-400" aria-hidden="true"></span>En línea · asistente de TiendaFlex</p>
      </div>
      <button type="button" data-chat-reiniciar class="inline-flex size-10 items-center justify-center rounded-xl text-violeta-100 transition hover:bg-white/15" aria-label="Reiniciar la conversación" title="Reiniciar"><?= icono('refresh-cw', 'size-5') ?></button>
      <button type="button" data-chat-cerrar class="inline-flex size-10 items-center justify-center rounded-xl text-violeta-100 transition hover:bg-white/15" aria-label="Cerrar el chat" title="Cerrar"><?= icono('x', 'size-6') ?></button>
    </header>

    <div class="grid min-h-0 flex-1 grid-rows-[auto_minmax(0,1fr)] md:grid-cols-[19.5rem_minmax(0,1fr)] md:grid-rows-1">
      <nav aria-label="Preguntas frecuentes" class="flex shrink-0 gap-2 overflow-x-auto border-b border-white/10 bg-ciruela-900/70 p-2.5 md:flex-col md:overflow-y-auto md:overflow-x-hidden md:border-b-0 md:border-r md:p-3">
        <p class="hidden items-center gap-2 px-1 pb-1 font-display text-xs font-extrabold uppercase tracking-widest text-turquesa-400 md:flex"><?= icono('circle-help', 'size-4') ?>Preguntas frecuentes</p>
        <?php foreach (ChatService::menu() as $i => $q): ?>
          <button type="button" data-faq="<?= $i ?>" data-pregunta="<?= e($q['etiqueta']) ?>" class="group flex shrink-0 items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-2 text-left transition hover:border-turquesa-400/60 hover:bg-white/10 aria-[current=true]:border-naranja-400 aria-[current=true]:bg-naranja-500/15 md:p-2.5">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-turquesa-400/15 text-turquesa-400 transition group-hover:bg-turquesa-400 group-hover:text-ciruela-950 md:size-10"><?= icono($q['icono'], 'size-[1.15rem]') ?></span>
            <span class="min-w-0 leading-tight"><span class="block whitespace-nowrap text-sm font-bold md:whitespace-normal"><?= e($q['etiqueta']) ?></span><span class="mt-0.5 hidden text-xs font-medium text-violeta-100/80 md:block"><?= e($q['detalle']) ?></span></span>
            <?= icono('chevron-right', 'ml-auto hidden size-4 shrink-0 text-violeta-100/60 transition group-hover:translate-x-0.5 group-hover:text-naranja-400 md:block') ?>
          </button>
        <?php endforeach; ?>
      </nav>

      <div class="flex min-h-0 flex-col bg-[radial-gradient(circle_at_top_right,rgba(124,58,237,.2),transparent_55%)]">
        <div data-chat-mensajes class="min-h-0 flex-1 space-y-3 overflow-y-auto scroll-smooth px-4 py-4" aria-live="polite"></div>
        <div data-chat-acciones class="flex shrink-0 flex-wrap items-center gap-2 px-4 pb-2">
          <button type="button" data-chat-siguiente class="inline-flex h-10 items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 text-xs font-extrabold uppercase tracking-wide transition hover:bg-white hover:text-ciruela-950"><span class="sm:hidden">Siguiente</span><span class="hidden sm:inline">Siguiente pregunta</span><?= icono('arrow-right', 'size-4') ?></button>
          <a data-chat-whatsapp href="<?= e($wa) ?>" target="_blank" rel="noopener" class="inline-flex size-10 items-center justify-center rounded-full bg-[#128C4B] text-white transition hover:scale-110" aria-label="Seguir por WhatsApp (abre en otra pestaña)" title="Seguir por WhatsApp"><?= icono('whatsapp', 'size-5') ?></a>
          <a href="<?= View::url('tienda') ?>" class="ml-auto inline-flex h-10 items-center gap-2 rounded-full bg-naranja-500 px-4 text-xs font-extrabold uppercase tracking-wide text-white shadow-lg shadow-naranja-500/30 transition hover:bg-naranja-400"><?= icono('store', 'size-4') ?><span class="sm:hidden">Tienda</span><span class="hidden sm:inline">Ver la tienda</span></a>
        </div>
        <div data-chat-opciones class="flex shrink-0 gap-2 overflow-x-auto px-4 pb-2 empty:hidden"></div>
        <form data-chat-formulario class="flex shrink-0 items-center gap-2 border-t border-white/10 bg-ciruela-900/70 p-3 pb-[max(.75rem,env(safe-area-inset-bottom))]">
          <label class="sr-only" for="chat-entrada">Escribe tu consulta</label>
          <input id="chat-entrada" type="text" maxlength="200" autocomplete="off" placeholder="Escribe aquí, por ejemplo «150 Bs»" class="min-w-0 flex-1 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-base text-white outline-none placeholder:text-violeta-100/70 focus:border-turquesa-400 sm:text-sm">
          <button type="submit" class="inline-flex size-11 shrink-0 items-center justify-center rounded-2xl bg-naranja-500 text-white transition hover:bg-naranja-400 active:scale-95" aria-label="Enviar mensaje"><?= icono('send', 'size-5') ?></button>
        </form>
        <p class="shrink-0 bg-ciruela-900/70 px-4 pb-2 text-center text-[11px] font-semibold text-violeta-100/70">Tienda de ejemplo: envíos y pagos son simulados.</p>
      </div>
    </div>
  </section>
</div>

<a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="group fixed bottom-3 right-3 z-[90] inline-flex size-16 items-center justify-center rounded-full bg-[#25D366] text-white shadow-2xl shadow-emerald-900/40 ring-4 ring-white/80 transition duration-300 hover:scale-110 sm:bottom-5 sm:right-5" aria-label="Escribir por WhatsApp (abre en otra pestaña)">
  <?= icono('whatsapp', 'size-8') ?>
  <span class="pointer-events-none absolute right-[4.75rem] hidden whitespace-nowrap rounded-xl bg-ciruela-900 px-3 py-2 text-xs font-extrabold opacity-0 shadow-xl transition group-hover:opacity-100 group-focus-visible:opacity-100 lg:block">Escríbenos por WhatsApp</span>
</a>
