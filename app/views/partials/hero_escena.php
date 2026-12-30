<?php /* Escena del hero: los anillos de Santa Cruz como mapa de entregas, un paquete con etiqueta y Flexi. */ ?>
<svg viewBox="0 0 620 560" class="mx-auto w-full max-w-xl drop-shadow-2xl" role="img" aria-label="Ilustración: mapa de anillos de Santa Cruz con una ruta de entrega, un paquete con etiqueta de precio y Flexi, la mascota resorte">
  <defs>
    <radialGradient id="hg" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#2dd4bf" stop-opacity=".45"/><stop offset="1" stop-color="#7c3aed" stop-opacity="0"/></radialGradient>
    <linearGradient id="caja" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fdba74"/><stop offset="1" stop-color="#f97316"/></linearGradient>
  </defs>
  <circle cx="310" cy="280" r="270" fill="url(#hg)"/>
  <g fill="none" stroke="#fff" stroke-linecap="round">
    <g stroke-opacity=".22" stroke-width="3" stroke-dasharray="2 10">
      <circle cx="310" cy="280" r="60"/><circle cx="310" cy="280" r="115"/><circle cx="310" cy="280" r="170"/><circle cx="310" cy="280" r="225"/>
    </g>
    <g stroke-opacity=".14" stroke-width="2"><path d="M310 55v450M85 280h450M151 121l318 318M469 121L151 439"/></g>
    <path d="M310 280c40 20 90-10 120-60s90-40 110-90" stroke="#fb923c" stroke-width="5" stroke-dasharray="4 12" stroke-opacity=".9"/>
  </g>
  <g class="animate-pulsar" style="transform-origin:310px 280px"><circle cx="310" cy="280" r="14" fill="#14b8a6" stroke="#fff" stroke-width="4"/></g>
  <g transform="translate(540 130)"><path d="M0 0c-18 0-30 14-30 30 0 22 30 50 30 50s30-28 30-50C30 14 18 0 0 0z" fill="#f97316" stroke="#fff" stroke-width="4"/><circle cx="0" cy="28" r="10" fill="#fff"/></g>
  <text x="318" y="318" fill="#ccfbf1" font-size="15" font-weight="700" font-family="Sora, sans-serif" opacity=".9">Tienda</text>
  <text x="372" y="162" fill="#ede9fe" font-size="12" font-weight="700" opacity=".7" font-family="DM Sans, sans-serif">3.er anillo</text>
  <text x="420" y="92" fill="#ede9fe" font-size="12" font-weight="700" opacity=".7" font-family="DM Sans, sans-serif">4.º anillo</text>

  <g class="animate-flotar" style="transform-origin:420px 400px">
    <path d="M330 330l100-34 110 34v124l-110 36-100-36z" fill="url(#caja)" stroke="#1E1B2E" stroke-width="6" stroke-linejoin="round"/>
    <path d="M330 330l100 36 110-36M430 366v124" fill="none" stroke="#1E1B2E" stroke-width="6" stroke-linejoin="round"/>
    <path d="M392 312l100 34v40l-24-8V330l-76-26z" fill="#fff7ed" stroke="#1E1B2E" stroke-width="5" stroke-linejoin="round" opacity=".95"/>
    <path d="M470 372c40 20 38 60 38 90" fill="none" stroke="#fff7ed" stroke-width="4" stroke-linecap="round" stroke-dasharray="2 9"/>
    <g transform="translate(496 440) rotate(8)">
      <path d="M0 0h96l14 24-14 24H0z" fill="#fff8f0" stroke="#1E1B2E" stroke-width="5" stroke-linejoin="round"/>
      <circle cx="14" cy="24" r="5" fill="#7c3aed"/>
      <text x="28" y="22" font-family="Sora, sans-serif" font-size="12" font-weight="800" fill="#7c3aed">−23%</text>
      <text x="28" y="39" font-family="Sora, sans-serif" font-size="13" font-weight="800" fill="#1E1B2E">Bs 99</text>
    </g>
  </g>
  <g class="animate-flotar" style="animation-delay:-2s;transform-origin:130px 420px"><svg x="40" y="250" width="190" height="238" viewBox="0 0 120 150"><use href="#flexi"/></svg></g>
  <g fill="#fb923c"><circle cx="86" cy="120" r="6"/><circle cx="548" cy="330" r="5" fill="#2dd4bf"/><circle cx="150" cy="80" r="4" fill="#2dd4bf"/><path d="M270 40l6 14 14 6-14 6-6 14-6-14-14-6 14-6z" fill="#fff" opacity=".8"/></g>
</svg>
