/* Chat de Flexi: ventana flotante con respuestas del rubro (las responde /api/chat con datos reales). */
(function () {
  'use strict';
  const raiz = document.getElementById('flexi-chat');
  if (!raiz) return;
  const { $, esc } = window.TFutil;
  const abrir = $('[data-chat-abrir]', raiz), ventana = $('[data-chat-ventana]', raiz), lista = $('[data-chat-mensajes]', raiz);
  const opciones = $('[data-chat-opciones]', raiz), form = $('[data-chat-formulario]', raiz), entrada = $('#chat-entrada', raiz);
  const MENU = [['Costos y tiempos de envío'], ['Cómo pagar'], ['Ofertas de hoy'], ['Regalo según mi presupuesto'], ['Seguir mi pedido'], ['Hablar con una persona']];
  const reducido = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let ocupado = false, iniciado = false;

  const burbujaBot = (html) => `<div class="flex items-end gap-2 animate-entrar"><span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-turquesa-100"><svg class="size-7" aria-hidden="true"><use href="#flexi"/></svg></span><div class="max-w-[85%] space-y-2 rounded-2xl rounded-bl-md bg-white/10 px-4 py-2.5 text-sm leading-relaxed text-white">${html}</div></div>`;
  const burbujaUsuario = (t) => `<div class="flex justify-end animate-entrar"><p class="max-w-[85%] rounded-2xl rounded-br-md bg-naranja-500 px-4 py-2.5 text-sm font-semibold text-white">${esc(t)}</p></div>`;
  const bajar = () => { lista.scrollTo({ top: lista.scrollHeight, behavior: reducido ? 'auto' : 'smooth' }); };
  const guardar = () => { try { sessionStorage.setItem('flexi', lista.innerHTML); } catch (e) { /* sin almacenamiento */ } };

  function textoHtml(t) { return esc(t).split('\n').map((l) => l.startsWith('•') ? `<span class="block pl-1">${l}</span>` : l).join('<br>').replace(/<br><span/g, '<span'); }

  function pintarOpciones(ops) {
    opciones.innerHTML = (ops || []).map((o, i) => `<button type="button" data-op="${i}" class="rounded-full border border-turquesa-400/50 bg-turquesa-400/10 px-3.5 py-2 text-xs font-bold text-turquesa-100 transition hover:bg-turquesa-400 hover:text-ciruela-950">${esc(o.etiqueta)}</button>`).join('');
    opciones._ops = ops || [];
  }

  function respuestaHtml(r) {
    let h = `<p>${textoHtml(r.texto)}</p>`;
    if (r.productos && r.productos.length) h += '<ul class="space-y-2">' + r.productos.map((p) => `<li><a href="${esc(p.url)}" class="flex items-center gap-2.5 rounded-xl bg-white/10 p-2 transition hover:bg-white/20"><img src="${esc(p.imagen)}" alt="" class="size-12 rounded-lg bg-white object-cover"><span class="min-w-0 text-xs font-bold"><span class="line-clamp-2">${esc(p.nombre)}</span><span class="whitespace-nowrap text-naranja-400">${esc(p.precio)}</span></span></a></li>`).join('') + '</ul>';
    if (r.enlace) h += `<a href="${esc(r.enlace.url)}" ${r.enlace.externo ? 'target="_blank" rel="noopener"' : ''} class="inline-flex items-center gap-1.5 rounded-full bg-naranja-500 px-3.5 py-1.5 text-xs font-extrabold text-white hover:bg-naranja-400">${esc(r.enlace.etiqueta)} →</a>`;
    return h;
  }

  async function enviar(texto) {
    texto = (texto || '').trim(); if (!texto || ocupado) return;
    ocupado = true; pintarOpciones([]);
    lista.insertAdjacentHTML('beforeend', burbujaUsuario(texto));
    const escribiendo = document.createElement('div');
    escribiendo.innerHTML = burbujaBot('<span class="inline-flex gap-1" aria-label="Flexi está escribiendo"><i class="size-2 animate-bounce rounded-full bg-turquesa-400"></i><i class="size-2 animate-bounce rounded-full bg-turquesa-400 [animation-delay:.15s]"></i><i class="size-2 animate-bounce rounded-full bg-turquesa-400 [animation-delay:.3s]"></i></span>');
    lista.appendChild(escribiendo); bajar();
    let r;
    try { r = (await window.TFpost('api/chat', { mensaje: texto })).datos; } catch (e) { r = null; }
    if (!r || !r.texto) r = { texto: 'Tuve un problema de conexión. Puedes seguir por WhatsApp.', opciones: [], productos: [], enlace: null };
    setTimeout(() => {
      escribiendo.remove();
      lista.insertAdjacentHTML('beforeend', burbujaBot(respuestaHtml(r)));
      pintarOpciones(r.opciones && r.opciones.length ? r.opciones : MENU.slice(0, 4).map((m) => ({ etiqueta: m[0] })));
      ocupado = false; guardar(); bajar();
    }, reducido ? 0 : 450);
  }

  function inicio() {
    lista.innerHTML = ''; iniciado = true;
    lista.insertAdjacentHTML('beforeend', burbujaBot('<p>¡Hola! Soy <strong>Flexi</strong>, el resorte más veloz de Santa Cruz. Te ayudo con envíos, pagos, ofertas y a elegir un regalo.</p><p>Esta tienda es de ejemplo: los pagos son simulados.</p>'));
    pintarOpciones(MENU.map((m) => ({ etiqueta: m[0] })));
    guardar();
  }

  function mostrar(v) {
    ventana.classList.toggle('oculto', !v); abrir.classList.toggle('oculto', v);
    abrir.setAttribute('aria-expanded', v);
    if (v) { if (!iniciado) { let g = null; try { g = sessionStorage.getItem('flexi'); } catch (e) { /* nada */ } if (g) { lista.innerHTML = g; iniciado = true; pintarOpciones(MENU.slice(0, 4).map((m) => ({ etiqueta: m[0] }))); } else inicio(); } entrada.focus(); bajar(); } else abrir.focus();
  }

  abrir.addEventListener('click', () => mostrar(true));
  $('[data-chat-cerrar]', raiz).addEventListener('click', () => mostrar(false));
  $('[data-chat-reiniciar]', raiz).addEventListener('click', () => { try { sessionStorage.removeItem('flexi'); } catch (e) { /* nada */ } inicio(); });
  form.addEventListener('submit', (e) => { e.preventDefault(); const t = entrada.value; entrada.value = ''; enviar(t); });
  opciones.addEventListener('click', (e) => { const b = e.target.closest('[data-op]'); if (b) enviar(opciones._ops[+b.dataset.op].etiqueta); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !ventana.classList.contains('oculto')) mostrar(false); });
  document.addEventListener('mousedown', (e) => { if (!ventana.classList.contains('oculto') && !raiz.contains(e.target) && window.matchMedia('(min-width: 640px)').matches) mostrar(false); });
  ventana.addEventListener('click', (e) => { if (e.target.closest('a[href]:not([target])') && !window.matchMedia('(min-width: 640px)').matches) mostrar(false); });
})();
