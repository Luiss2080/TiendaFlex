/* Pie: frase «Necesito…» hacia WhatsApp, copiar correo, subir y estado de atención con la hora de Bolivia (UTC-4). */
(function () {
  'use strict';
  const { $, $$ } = window.TFutil;
  const quieto = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Frase de WhatsApp con ejemplos que van pasando mientras el campo está vacío.
  const wa = $('[data-wa-form]');
  if (wa) {
    const entrada = $('[data-wa-texto]', wa), ej = $('[data-wa-ejemplo]', wa), mascota = $('[data-flexi-pie]', wa);
    const lista = JSON.parse(ej.dataset.ejemplos || '[]');
    let i = 0;
    const vacio = () => entrada.value.trim() === '';
    entrada.addEventListener('input', () => {
      ej.classList.toggle('oculto', !vacio());
      if (mascota) mascota.style.transform = vacio() ? '' : 'translateY(-4px) rotate(-6deg)';
    });
    if (!quieto && lista.length > 1) {
      setInterval(() => {
        if (!vacio() || document.hidden) return;
        i = (i + 1) % lista.length;
        ej.firstElementChild.textContent = lista[i] + '…';
        ej.animate([{ opacity: 0, transform: 'translateY(8px)' }, { opacity: 1, transform: 'none' }], { duration: 350, easing: 'ease-out' });
      }, 2800);
    }
    wa.addEventListener('submit', (e) => {
      e.preventDefault();
      const t = entrada.value.trim();
      window.open(wa.dataset.wa.split('?')[0] + '?text=' + encodeURIComponent(t ? 'Hola TiendaFlex, necesito ' + t : 'Hola TiendaFlex, quiero hacer una consulta.'), '_blank', 'noopener');
    });
  }

  $$('[data-copiar]').forEach((b) => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copiar); window.TFtoast('Correo copiado'); } catch (_) { window.TFtoast('No se pudo copiar', false); }
  }));

  // Aviso de cookies: se muestra hasta que la persona lo acepta.
  const galletas = $('[data-cookies]');
  if (galletas) {
    let vistas = false;
    try { vistas = localStorage.getItem('tf-cookies') === '1'; } catch (_) { /* sin almacenamiento */ }
    galletas.classList.toggle('oculto', vistas);
    $('[data-cookies-aceptar]', galletas).addEventListener('click', () => {
      try { localStorage.setItem('tf-cookies', '1'); } catch (_) { /* sin almacenamiento */ }
      galletas.classList.add('oculto');
    });
  }

  const subir = $('[data-subir]');
  if (subir) subir.addEventListener('click', () => window.scrollTo({ top: 0, behavior: quieto ? 'auto' : 'smooth' }));

  // Atención: lunes a sábado de 9:00 a 19:00, siempre con la hora de Bolivia (UTC-4), sin importar el huso del visitante.
  const caja = $('[data-atencion]');
  if (caja) {
    const pintar = () => {
      const b = new Date(Date.now() - 4 * 3600e3), dia = b.getUTCDay(), h = b.getUTCHours() + b.getUTCMinutes() / 60;
      const abierto = dia !== 0 && h >= 9 && h < 19;
      $('[data-atencion-etiqueta]', caja).textContent = abierto ? 'Atendiendo ahora' : 'Cerrado ahora';
      caja.classList.toggle('text-emerald-400', abierto);
      caja.classList.toggle('text-violeta-100/70', !abierto);
      const punto = caja.firstElementChild;
      punto.classList.toggle('bg-emerald-400', abierto); punto.classList.toggle('animate-pulsar', abierto); punto.classList.toggle('bg-white/40', !abierto);
      const txt = $('[data-atencion-texto]');
      if (txt) txt.textContent = abierto ? 'Atendiendo ahora · cerramos a las 19:00' : ((dia === 6 && h >= 19) || dia === 0 ? 'Cerrado ahora · abrimos el lunes a las 9:00' : 'Cerrado ahora · abrimos a las 9:00');
    };
    pintar();
    setInterval(pintar, 60000);
  }
})();
