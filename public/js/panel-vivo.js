/* Cifras que cuentan al entrar al panel. El número final ya está en el HTML: si algo falla, se ve igual. */
(function () {
  'use strict';
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  document.querySelectorAll('[data-cuenta]').forEach((el) => {
    const nodo = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    let t;
    while ((t = nodo.nextNode())) {
      const m = t.nodeValue.match(/\d{1,3}(?:\.\d{3})*(?:,\d+)?/);
      if (!m) continue;
      const texto = t.nodeValue, actual = t, dec = (m[0].split(',')[1] || '').length;
      const fin = parseFloat(m[0].replace(/\./g, '').replace(',', '.'));
      const fmt = new Intl.NumberFormat('es-BO', { minimumFractionDigits: dec, maximumFractionDigits: dec, useGrouping: 'always' });
      let inicio;
      const paso = (ahora) => {
        inicio = inicio || ahora;
        const p = Math.min(1, (ahora - inicio) / 900);
        actual.nodeValue = p === 1 ? texto : texto.replace(m[0], fmt.format(fin * (1 - Math.pow(1 - p, 3))));
        if (p < 1) requestAnimationFrame(paso);
      };
      requestAnimationFrame(paso);
      // Respaldo: con la pestaña oculta no hay cuadros y no debe quedar a medias.
      setTimeout(() => { actual.nodeValue = texto; }, 1500);
      break;
    }
  });
})();
