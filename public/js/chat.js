/* Chat de Flexi: ventana de dos columnas con preguntas frecuentes; las respuestas las da /api/chat con datos reales. */
(function () {
  'use strict';
  const raiz = document.getElementById('flexi-chat');
  if (!raiz) return;
  const { $, $$, esc } = window.TFutil;
  const abrir = $('[data-chat-abrir]', raiz), ventana = $('[data-chat-ventana]', raiz), lista = $('[data-chat-mensajes]', raiz);
  const opciones = $('[data-chat-opciones]', raiz), form = $('[data-chat-formulario]', raiz), entrada = $('#chat-entrada', raiz);
  const saludo = $('[data-chat-saludo]', raiz), faqs = $$('[data-faq]', raiz);
  const reducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const escritorio = window.matchMedia('(min-width: 768px)');
  let ocupado = false, actual = -1;

  const guardar = () => { try { sessionStorage.setItem('flexi', JSON.stringify({ h: lista.innerHTML, i: actual })); } catch (e) { /* sin almacenamiento */ } };
  const bajar = () => lista.scrollTo({ top: lista.scrollHeight, behavior: reducido ? 'auto' : 'smooth' });
  const avatar = '<span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-turquesa-100"><svg class="size-7" aria-hidden="true"><use href="#flexi"/></svg></span>';
  const burbujaBot = (html) => `<div class="flex items-end gap-2 animate-entrar">${avatar}<div class="max-w-[88%] space-y-2 rounded-2xl rounded-bl-md bg-white/10 px-4 py-2.5 text-sm leading-relaxed text-white">${html}</div></div>`;
  const burbujaUsuario = (t) => `<div class="flex justify-end animate-entrar"><p class="max-w-[85%] rounded-2xl rounded-br-md bg-naranja-500 px-4 py-2.5 text-sm font-semibold text-white">${esc(t)}</p></div>`;
  const puntos = '<span class="inline-flex gap-1 py-1" role="status" aria-label="Flexi está escribiendo">' + [0, 1, 2].map((n) => `<i class="size-2 animate-bounce rounded-full bg-turquesa-400" style="animation-delay:${n * 0.15}s"></i>`).join('') + '</span>';

  function textoHtml(t) {
    return esc(t).split('\n').map((l) => (l.startsWith('•') ? `<span class="block pl-1">${l}</span>` : l)).join('<br>').replace(/<br><span/g, '<span');
  }

  function pintarOpciones(ops) {
    opciones.innerHTML = (ops || []).slice(0, 5).map((o, i) => `<button type="button" data-op="${i}" class="shrink-0 rounded-full border border-turquesa-400/50 bg-turquesa-400/10 px-3.5 py-2 text-xs font-bold text-turquesa-100 transition hover:bg-turquesa-400 hover:text-ciruela-950">${esc(o.etiqueta)}</button>`).join('');
    opciones._ops = ops || [];
  }

  function respuestaHtml(r) {
    let h = `<p>${textoHtml(r.texto)}</p>`;
    if (r.productos && r.productos.length) {
      h += '<ul class="space-y-2">' + r.productos.map((p) => `<li><a href="${esc(p.url)}" class="flex items-center gap-2.5 rounded-xl bg-white/10 p-2 transition hover:bg-white/20"><img src="${esc(p.imagen)}" alt="" class="size-12 rounded-lg bg-white object-cover"><span class="min-w-0 text-xs font-bold"><span class="line-clamp-2">${esc(p.nombre)}</span><span class="whitespace-nowrap text-naranja-400">${esc(p.precio)}</span></span></a></li>`).join('') + '</ul>';
    }
    if (r.enlace) h += `<a href="${esc(r.enlace.url)}" ${r.enlace.externo ? 'target="_blank" rel="noopener"' : ''} class="inline-flex items-center gap-1.5 rounded-full bg-naranja-500 px-3.5 py-1.5 text-xs font-extrabold text-white hover:bg-naranja-400">${esc(r.enlace.etiqueta)} →</a>`;
    return h;
  }

  function marcar(i) {
    actual = i;
    faqs.forEach((b, n) => { if (n === i) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); });
    if (i >= 0 && !escritorio.matches) faqs[i].scrollIntoView({ inline: 'center', block: 'nearest', behavior: reducido ? 'auto' : 'smooth' });
  }

  async function enviar(texto, indice) {
    texto = (texto || '').trim();
    if (!texto || ocupado) return;
    ocupado = true; pintarOpciones([]);
    marcar(typeof indice === 'number' ? indice : faqs.findIndex((b) => b.dataset.pregunta === texto));
    lista.insertAdjacentHTML('beforeend', burbujaUsuario(texto));
    const escribiendo = document.createElement('div');
    escribiendo.innerHTML = burbujaBot(puntos);
    lista.appendChild(escribiendo); bajar();
    let r = null;
    try { r = (await window.TFpost('api/chat', { mensaje: texto })).datos; } catch (e) { /* sin conexión */ }
    if (!r || !r.texto) r = { texto: 'Tuve un problema de conexión. Puedes seguir por WhatsApp.', opciones: [], productos: [], enlace: null };
    setTimeout(() => {
      escribiendo.remove();
      lista.insertAdjacentHTML('beforeend', burbujaBot(respuestaHtml(r)));
      pintarOpciones(r.opciones && r.opciones.length ? r.opciones : []);
      ocupado = false; guardar(); bajar();
    }, reducido ? 0 : 600);
  }

  function inicio() {
    lista.innerHTML = ''; marcar(-1);
    lista.insertAdjacentHTML('beforeend', burbujaBot('<p>¡Hola! Soy <strong>Flexi</strong>, el resorte más veloz de Santa Cruz. Te ayudo con envíos, pagos, ofertas y a elegir un regalo.</p><p class="text-xs text-violeta-100">Esta tienda es de ejemplo: los pagos y los envíos son simulados. Elige una pregunta o escríbeme.</p>'));
    pintarOpciones([]); guardar();
  }

  function restaurar() {
    let g = null;
    try { g = JSON.parse(sessionStorage.getItem('flexi') || 'null'); } catch (e) { /* nada */ }
    if (g && g.h) { lista.innerHTML = g.h; marcar(typeof g.i === 'number' ? g.i : -1); } else inicio();
  }

  function mostrar(v) {
    ventana.classList.toggle('oculto', !v);
    abrir.setAttribute('aria-expanded', String(v));
    abrir.setAttribute('aria-label', v ? 'Cerrar el chat con Flexi' : 'Abrir el chat con Flexi');
    if (!escritorio.matches) document.documentElement.style.overflow = v ? 'hidden' : '';
    if (v) {
      if (!lista.childElementCount) restaurar();
      saludo.classList.add('oculto'); entrada.focus(); bajar();
    } else { document.documentElement.style.overflow = ''; abrir.focus(); }
  }

  abrir.addEventListener('click', () => mostrar(ventana.classList.contains('oculto')));
  $('[data-chat-cerrar]', raiz).addEventListener('click', () => mostrar(false));
  $('[data-chat-reiniciar]', raiz).addEventListener('click', () => { try { sessionStorage.removeItem('flexi'); } catch (e) { /* nada */ } inicio(); });
  form.addEventListener('submit', (e) => { e.preventDefault(); const t = entrada.value; entrada.value = ''; enviar(t); });
  faqs.forEach((b, i) => b.addEventListener('click', () => enviar(b.dataset.pregunta, i)));
  $('[data-chat-siguiente]', raiz).addEventListener('click', () => { const i = (actual + 1) % faqs.length; enviar(faqs[i].dataset.pregunta, i); });
  opciones.addEventListener('click', (e) => { const b = e.target.closest('[data-op]'); if (b) enviar(opciones._ops[+b.dataset.op].etiqueta); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !ventana.classList.contains('oculto')) mostrar(false); });
  ventana.addEventListener('click', (e) => { if (e.target.closest('a[href]:not([target])') && !escritorio.matches) mostrar(false); });

  // Saludo flotante: una sola vez por visita, a los 4 segundos.
  $('[data-chat-saludo-cerrar]', raiz).addEventListener('click', () => saludo.classList.add('oculto'));
  let visto = false;
  try { visto = !!(sessionStorage.getItem('flexi-saludo') || sessionStorage.getItem('flexi')); } catch (e) { /* nada */ }
  if (!visto && window.innerWidth >= 640) {
    setTimeout(() => {
      if (!ventana.classList.contains('oculto')) return;
      saludo.classList.remove('oculto');
      try { sessionStorage.setItem('flexi-saludo', '1'); } catch (e) { /* nada */ }
      setTimeout(() => saludo.classList.add('oculto'), 12000);
    }, 4000);
  }
})();
