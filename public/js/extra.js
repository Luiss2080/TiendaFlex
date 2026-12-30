/* Cabecera completa: menú Tienda, sombra al desplazar, cuentas animadas y botón de subir. */
(function () {
  'use strict';
  const { $, $$ } = window.TFutil;
  const quieto = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const cab = $('#cabecera');
  if (cab) { const f = () => { cab.dataset.s = window.scrollY > 40 ? '1' : '0'; }; f(); addEventListener('scroll', f, { passive: true }); }

  const mega = $('[data-mega]');
  if (mega) {
    const b = $('[data-mega-boton]', mega), p = $('[data-mega-panel]', mega); let t;
    const poner = (v) => { clearTimeout(t); p.classList.toggle('oculto', !v); b.setAttribute('aria-expanded', v); };
    const tarde = () => { t = setTimeout(() => poner(false), 160); };
    b.addEventListener('click', () => poner(p.classList.contains('oculto')));
    mega.addEventListener('mouseenter', () => poner(true)); mega.addEventListener('mouseleave', tarde);
    mega.addEventListener('focusout', (e) => { if (!mega.contains(e.relatedTarget)) tarde(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !p.classList.contains('oculto')) { poner(false); b.focus(); } });
  }

  const contar = (el) => {
    const fin = +el.dataset.cuenta; if (quieto) { el.textContent = fin; return; }
    const ini = performance.now();
    const paso = (n) => { const k = Math.min(1, (n - ini) / 1200); el.textContent = Math.round(fin * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(paso); };
    requestAnimationFrame(paso);
  };
  const nums = $$('[data-cuenta]');
  if ('IntersectionObserver' in window) { const o = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { contar(e.target); o.unobserve(e.target); } })); nums.forEach((n) => o.observe(n)); } else nums.forEach(contar);

  const subir = $('[data-subir]');
  if (subir) { addEventListener('scroll', () => subir.classList.toggle('oculto', window.scrollY < 600), { passive: true }); subir.addEventListener('click', () => window.scrollTo({ top: 0, behavior: quieto ? 'auto' : 'smooth' })); }
})();
