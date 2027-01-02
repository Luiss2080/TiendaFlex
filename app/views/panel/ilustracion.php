<?php /* Ilustración del encabezado: etiqueta colgante con el icono del módulo, resorte y cajas. $icono */ ?>
<div class="pointer-events-none relative hidden h-44 w-56 shrink-0 md:block" aria-hidden="true">
  <svg viewBox="0 0 224 176" class="absolute inset-0 size-full">
    <circle cx="150" cy="92" r="74" fill="#fff" opacity=".09"/><circle cx="150" cy="92" r="52" fill="none" stroke="#fff" stroke-opacity=".25" stroke-width="2" stroke-dasharray="4 8" class="girar-lento"/>
    <g class="animate-flotar"><path d="M14 112l26-12 26 12-26 12z" fill="#fdba74"/><path d="M14 112v28l26 12v-28z" fill="#f97316"/><path d="M66 112v28l-26 12v-28z" fill="#ea580c"/></g>
    <path class="animate-resorte origin-bottom" d="M188 166c-20 0-20-9 0-9s20-9 0-9-20-9 0-9 20-9 0-9-20-9 0-9" fill="none" stroke="#5eead4" stroke-width="5" stroke-linecap="round"/>
    <circle cx="36" cy="34" r="6" fill="#5eead4" class="animate-flotar"/><path d="M204 26l4 9 10 1-7 7 2 10-9-5-9 5 2-10-7-7 10-1z" fill="#fdba74" class="animate-resorte origin-center"/>
  </svg>
  <div class="colgante absolute left-[92px] top-0 flex flex-col items-center">
    <span class="h-10 w-0.5 bg-white/70"></span>
    <span class="relative flex h-28 w-24 items-center justify-center rounded-b-3xl rounded-t-[2rem] bg-white text-ciruela-900 shadow-2xl"><i class="absolute top-2.5 size-3 rounded-full bg-ciruela-900/80"></i><?= icono($icono, 'mt-3 size-12') ?></span>
  </div>
</div>
