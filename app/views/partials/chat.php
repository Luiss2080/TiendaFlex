<?php /* Chat de Flexi (ventana flotante a la izquierda) y botón de WhatsApp (a la derecha). La lógica vive en public/js/chat.js. */ ?>
<div id="flexi-chat" class="fixed bottom-3 left-3 z-[90] flex items-end sm:bottom-5 sm:left-5" data-endpoint="<?= e(View::url('api/chat')) ?>">
  <button type="button" data-chat-abrir class="group relative flex items-center gap-3 rounded-full bg-ciruela-900 py-2 pl-2 pr-5 text-white shadow-2xl shadow-ciruela-900/40 ring-2 ring-turquesa-400/60 transition hover:scale-105 animate-pulsar" aria-label="Abrir el chat con Flexi" aria-expanded="false">
    <span class="relative inline-flex size-12 items-center justify-center rounded-full bg-turquesa-100"><svg class="size-10 animate-flotar" aria-hidden="true"><use href="#flexi"/></svg><span class="absolute -right-0.5 -top-0.5 size-3.5 rounded-full border-2 border-ciruela-900 bg-emerald-400"></span></span>
    <span class="hidden text-left leading-tight sm:block"><span class="block text-sm font-extrabold">¡Hola! Soy Flexi</span><span class="block text-xs text-violeta-100">¿Te ayudo con tu compra?</span></span>
  </button>

  <section data-chat-ventana role="dialog" aria-label="Chat con Flexi" class="oculto relative flex h-[min(620px,calc(100dvh-1.5rem))] w-[calc(100vw-1.5rem)] origin-bottom-left flex-col overflow-hidden rounded-[1.75rem] border border-turquesa-400/40 bg-ciruela-950 text-white shadow-[0_30px_80px_-20px_rgba(0,0,0,.9),0_0_60px_-20px_rgba(45,212,191,.45)] sm:w-[400px]">
    <header class="flex items-center gap-3 border-b border-white/10 bg-gradient-to-r from-ciruela-800 to-violeta-700 px-4 py-3">
      <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-full bg-turquesa-100"><svg class="size-10" aria-hidden="true"><use href="#flexi"/></svg></span>
      <div class="min-w-0 flex-1 leading-tight">
        <p class="font-display text-base font-extrabold">Flexi</p>
        <p class="flex items-center gap-1.5 text-xs text-violeta-100"><span class="size-2 rounded-full bg-emerald-400"></span>Asistente de TiendaFlex · en línea</p>
      </div>
      <button type="button" data-chat-reiniciar class="rounded-xl p-2 text-violeta-100 hover:bg-white/15" aria-label="Reiniciar la conversación"><?= icono('refresh-cw', 'size-5') ?></button>
      <button type="button" data-chat-cerrar class="rounded-xl p-2 text-violeta-100 hover:bg-white/15" aria-label="Cerrar el chat"><?= icono('x', 'size-5') ?></button>
    </header>
    <div data-chat-mensajes class="flex-1 space-y-3 overflow-y-auto scroll-smooth bg-[radial-gradient(circle_at_top_right,rgba(124,58,237,.18),transparent_55%)] px-4 py-4" aria-live="polite"></div>
    <div data-chat-opciones class="flex flex-wrap gap-2 px-4 pb-3"></div>
    <form data-chat-formulario class="flex items-center gap-2 border-t border-white/10 bg-ciruela-900/70 p-3">
      <label class="sr-only" for="chat-entrada">Escribe tu consulta</label>
      <input id="chat-entrada" type="text" maxlength="200" autocomplete="off" placeholder="Escribe tu consulta…" class="min-w-0 flex-1 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white outline-none placeholder:text-violeta-100/60 focus:border-turquesa-400">
      <button type="submit" class="inline-flex size-11 shrink-0 items-center justify-center rounded-2xl bg-naranja-500 text-white transition hover:bg-naranja-400 active:scale-95" aria-label="Enviar mensaje"><?= icono('send', 'size-5') ?></button>
    </form>
    <a data-chat-whatsapp href="<?= e(whatsapp_url('Hola TiendaFlex, quisiera ayuda con mi compra.')) ?>" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 bg-[#128C4B] px-4 py-2.5 text-sm font-extrabold text-white hover:bg-[#0f7a41]"><?= icono('whatsapp', 'size-5') ?>Continuar por WhatsApp</a>
  </section>
</div>

<a href="<?= e(whatsapp_url('Hola TiendaFlex, quisiera ayuda con mi compra.')) ?>" target="_blank" rel="noopener" class="fixed bottom-3 right-3 z-[90] inline-flex size-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-2xl shadow-emerald-900/30 ring-4 ring-white/70 transition hover:scale-110 sm:bottom-5 sm:right-5" aria-label="Escribir por WhatsApp (abre en otra pestaña)"><?= icono('whatsapp', 'size-7') ?></a>
