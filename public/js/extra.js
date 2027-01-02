/* Cabecera completa: sombra al desplazar, cuentas animadas. */
(function () {
  'use strict';
  const { $, $$ } = window.TFutil;
  const quieto = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const cab = $('#cabecera');
  if (cab) { const f = () => { cab.dataset.s = window.scrollY > 40 ? '1' : '0'; }; f(); addEventListener('scroll', f, { passive: true }); }

  const cu = $('[data-cuenta-menu]');
  if (cu) {
    const b = $('[data-cuenta-boton]', cu), p = $('[data-cuenta-panel]', cu);
    const poner = (v) => { p.classList.toggle('oculto', !v); b.setAttribute('aria-expanded', v); };
    b.addEventListener('click', () => poner(p.classList.contains('oculto')));
    document.addEventListener('click', (e) => { if (!cu.contains(e.target)) poner(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') poner(false); });
  }

  const contar = (el) => {
    const fin = +el.dataset.cuenta; if (quieto) { el.textContent = fin; return; }
    const ini = performance.now();
    const paso = (n) => { const k = Math.min(1, (n - ini) / 1200); el.textContent = Math.round(fin * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(paso); };
    requestAnimationFrame(paso);
  };
  const nums = $$('[data-cuenta]');
  if ('IntersectionObserver' in window) { const o = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { contar(e.target); o.unobserve(e.target); } })); nums.forEach((n) => o.observe(n)); } else nums.forEach(contar);
  // Respaldo: ninguna cifra se queda en cero aunque el observador no llegue a avisar.
  setTimeout(() => nums.forEach((n) => { n.textContent = n.dataset.cuenta; }), 2500);
})();
