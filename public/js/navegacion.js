/* Navegación del header: grupos desplegables (pasar, clic, teclado) y cajón del celular. */
(function () {
  'use strict';
  const { $, $$ } = window.TFutil;
  const grupos = $$('[data-grupo]');
  const hover = window.matchMedia('(hover: hover) and (pointer: fine)');

  function poner(g, v) {
    const b = $('[data-grupo-boton]', g), p = $('[data-grupo-panel]', g);
    clearTimeout(g._t);
    p.classList.toggle('oculto', !v); b.setAttribute('aria-expanded', String(v));
  }
  function cerrarTodos(salvo) { grupos.forEach((g) => { if (g !== salvo) poner(g, false); }); }

  grupos.forEach((g) => {
    const b = $('[data-grupo-boton]', g), p = $('[data-grupo-panel]', g);
    const abierto = () => !p.classList.contains('oculto');
    b.addEventListener('click', () => {
      cerrarTodos(g);
      if (g._hover && abierto()) { g._hover = false; return; } // abierto al pasar el puntero: el clic lo deja fijo
      poner(g, !abierto());
    });
    g.addEventListener('mouseenter', () => { if (hover.matches) { cerrarTodos(g); g._hover = !abierto(); poner(g, true); } });
    g.addEventListener('mouseleave', () => { if (hover.matches) { g._hover = false; g._t = setTimeout(() => poner(g, false), 170); } });
    g.addEventListener('focusout', (e) => { if (!g.contains(e.relatedTarget)) poner(g, false); });
    g.addEventListener('keydown', (e) => {
      const items = $$('a', p), i = items.indexOf(document.activeElement);
      if (e.key === 'Escape' && abierto()) { e.stopPropagation(); poner(g, false); b.focus(); }
      else if (e.key === 'ArrowDown') { e.preventDefault(); poner(g, true); (items[i + 1] || items[0]).focus(); }
      else if (e.key === 'ArrowUp' && abierto()) { e.preventDefault(); (items[i - 1] || items[items.length - 1]).focus(); }
    });
  });
  document.addEventListener('click', (e) => { if (!e.target.closest('[data-grupo]')) cerrarTodos(); });

  // Cajón del celular
  const abrir = $('[data-menu-abrir]'), cajon = $('#menu-movil');
  if (abrir && cajon) {
    const mostrar = (v) => {
      cajon.classList.toggle('oculto', !v); abrir.setAttribute('aria-expanded', String(v));
      document.documentElement.style.overflow = v ? 'hidden' : '';
      if (v) { const c = $('button[data-menu-cerrar]', cajon); if (c) c.focus(); } else abrir.focus();
    };
    abrir.addEventListener('click', () => mostrar(true));
    $$('[data-menu-cerrar]', cajon).forEach((c) => c.addEventListener('click', () => mostrar(false)));
    $$('a[href]', cajon).forEach((a) => a.addEventListener('click', () => mostrar(false)));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !cajon.classList.contains('oculto')) mostrar(false); });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (m) => { if (m.matches) mostrar(false); });
  }
})();
