/* Panel TiendaFlex: menú plegable, buscador Ctrl K, modales a dos columnas y confirmaciones propias. */
(function () {
  'use strict';
  const { $, $$, esc } = window.TFutil;
  const I = window.ICONOS || {};
  const TF = window.TF;
  const FONDOS = { violeta: 'from-violeta-600 to-ciruela-900', naranja: 'from-naranja-600 to-ciruela-900', turquesa: 'from-turquesa-600 to-ciruela-900' };
  const pila = []; // modales abiertos; Escape cierra solo el de encima

  // ---------- Menú lateral ----------
  const guardado = JSON.parse(localStorage.getItem('tf-grupos') || '{}');
  $$('[data-grupo]').forEach((g) => {
    const clave = g.dataset.grupo, lista = $('[data-grupo-lista]', g), btn = $('[data-grupo-boton]', g);
    const poner = (abierto) => { lista.classList.toggle('oculto', !abierto); btn.setAttribute('aria-expanded', abierto); };
    if (g.dataset.abierto !== '1' && clave in guardado) poner(guardado[clave]);
    btn.addEventListener('click', () => { const ab = lista.classList.contains('oculto'); poner(ab); guardado[clave] = ab; localStorage.setItem('tf-grupos', JSON.stringify(guardado)); });
  });
  const menu = $('#menu-lateral'), velo = $('[data-velo]');
  const menuMovil = (v) => { menu.classList.toggle('-translate-x-full', !v); velo.classList.toggle('oculto', !v); };
  const bm = $('[data-menu-panel]'); if (bm) bm.addEventListener('click', () => menuMovil(true));
  velo.addEventListener('click', () => menuMovil(false));

  // Plegar el menú (escritorio): solo iconos; se recuerda en el navegador.
  const bpl = $('[data-plegar]');
  const plegar = (v) => { document.body.dataset.p = v ? '1' : '0'; if (bpl) { bpl.setAttribute('aria-pressed', v); bpl.innerHTML = v ? I['panel-left'] : I['panel-left-close']; } };
  plegar(localStorage.getItem('tf-plegado') === '1');
  if (bpl) bpl.addEventListener('click', () => { const v = document.body.dataset.p !== '1'; plegar(v); localStorage.setItem('tf-plegado', v ? '1' : '0'); });
  const cp = $('[data-copiar-enlace]');
  if (cp) cp.addEventListener('click', async () => { try { await navigator.clipboard.writeText(location.href); window.TFtoast('Enlace copiado'); } catch (_) { window.TFtoast('No se pudo copiar', false); } });

  // ---------- Reloj ----------
  const hora = $('#reloj-hora'), fecha = $('#reloj-fecha');
  if (hora) {
    const tic = () => { const d = new Date(); hora.textContent = d.toLocaleTimeString('es-BO', { hour: '2-digit', minute: '2-digit' }); fecha.textContent = d.toLocaleDateString('es-BO', { weekday: 'long', day: 'numeric', month: 'long' }); };
    tic(); setInterval(tic, 30000);
  }

  // ---------- Modales ----------
  function abrirModal(html, { ancho = 'max-w-4xl', alCerrar } = {}) {
    const raiz = document.createElement('div');
    raiz.className = 'fixed inset-0 z-[110] flex items-end justify-center bg-ciruela-950/60 p-0 backdrop-blur-sm sm:items-center sm:p-6';
    raiz.innerHTML = `<div role="dialog" aria-modal="true" class="animate-entrar relative max-h-[94dvh] w-full ${ancho} overflow-hidden rounded-t-[2rem] bg-white shadow-2xl sm:rounded-[2rem]">${html}</div>`;
    const caja = raiz.firstElementChild;
    const previo = document.activeElement;
    const cerrar = () => {
      const i = pila.indexOf(api); if (i >= 0) pila.splice(i, 1); raiz.remove();
      if (!pila.length) document.body.style.overflow = '';
      if (previo && previo.focus) previo.focus();
      if (alCerrar) alCerrar();
    };
    const api = { raiz, caja, cerrar };
    raiz.addEventListener('mousedown', (e) => { if (e.target === raiz && pila[pila.length - 1] === api) cerrar(); });
    // Trampa de foco: Tab no sale del modal de encima.
    raiz.addEventListener('keydown', (e) => {
      if (e.key !== 'Tab') return;
      const l = $$('button:not([disabled]),[href],input:not([disabled]),select:not([disabled]),textarea:not([disabled])', caja); if (!l.length) return;
      if (e.shiftKey && document.activeElement === l[0]) { e.preventDefault(); l[l.length - 1].focus(); }
      else if (!e.shiftKey && document.activeElement === l[l.length - 1]) { e.preventDefault(); l[0].focus(); }
    });
    $$('[data-cerrar]', raiz).forEach((b) => b.addEventListener('click', cerrar));
    $('#modales').appendChild(raiz); pila.push(api);
    document.body.style.overflow = 'hidden';
    const foco = $('[data-foco]', caja) || $('input,select,textarea,button', caja); if (foco) foco.focus();
    return api;
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (!$('#paleta').classList.contains('oculto')) { cerrarPaleta(); return; }
      if (pila.length) { pila[pila.length - 1].cerrar(); e.stopPropagation(); }
    }
  });

  function confirmar({ titulo, texto, boton = 'Borrar' }) {
    return new Promise((ok) => {
      let resuelto = false;
      const fila = (k, v) => `<div class="rounded-2xl bg-white/15 px-3 py-2"><dt class="text-xs font-bold uppercase tracking-wider text-white/75">${k}</dt><dd class="font-display text-lg font-extrabold">${v}</dd></div>`;
      const izq = `<aside class="animate-tapa flex flex-col items-center justify-center gap-4 bg-gradient-to-br from-rose-600 to-ciruela-900 p-8 text-center text-white sm:w-64 sm:shrink-0"><span class="inline-flex size-20 items-center justify-center rounded-3xl bg-white/20 ring-4 ring-white/30">${I['alert-triangle'].replace('size-5', 'size-10')}</span>
        <div><p class="text-xs font-extrabold uppercase tracking-widest text-white/80">Confirmación crítica</p><h3 class="mt-1 font-display text-xl font-extrabold">¿Confirmar eliminación?</h3></div><dl class="grid w-full gap-2">${fila('Tipo de acción', 'Eliminación')}${fila('Reversible', 'No')}</dl></aside>`;
      const der = `<div class="flex flex-1 flex-col justify-center p-8 text-center"><h2 class="font-display text-2xl font-extrabold text-ciruela-900">${esc(titulo)}</h2><p class="mt-2 text-slate-600">${esc(texto)}</p>
        <div class="mt-6 flex flex-wrap justify-center gap-3"><button type="button" data-cerrar data-foco class="rounded-2xl border-2 border-ciruela-900/15 px-6 py-3 font-extrabold hover:bg-slate-50">Cancelar</button><button type="button" data-si class="inline-flex items-center gap-2 rounded-2xl bg-rose-600 px-6 py-3 font-extrabold text-white hover:bg-rose-700">${I['trash-2']}${esc(boton)}</button></div></div>`;
      const m = abrirModal(`<div class="flex flex-col sm:flex-row">${izq}${der}</div>`, { ancho: 'max-w-2xl', alCerrar: () => { if (!resuelto) ok(false); } });
      $('[data-si]', m.caja).addEventListener('click', () => { resuelto = true; ok(true); m.cerrar(); });
    });
  }

  async function llamar(ruta, metodo = 'GET', cuerpo) {
    const r = await fetch(TF.url + ruta, { method: metodo, credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': TF.csrf, 'X-Requested-With': 'XMLHttpRequest' }, body: cuerpo ? JSON.stringify(cuerpo) : undefined });
    return { ok: r.ok, datos: await r.json().catch(() => ({})) };
  }

  const cfg = (() => { const n = $('#modulo-cfg'); return n ? JSON.parse(n.textContent) : null; })();
  const T = (() => { const [n, g] = (cfg && cfg.singular) || ['registro', 'm']; const f = g === 'f'; return { n, f, nuevo: (f ? 'Nueva ' : 'Nuevo ') + n, editar: 'Editar ' + n, borrar: `¿Borrar ${f ? 'esta' : 'este'} ${n}?` }; })();
  const ruta = (s = '') => `panel/m/${cfg.slug}${s}`;

  // ---------- Ver ----------
  // Panel de color con foto o icono y los datos reales del registro (lo usan Ver y Editar).
  function lateral(d) {
    const fondo = FONDOS[d.color] || FONDOS.violeta;
    const icono = I[d.icono] ? I[d.icono].replace('size-5', 'size-12') : I.eye.replace('size-5', 'size-12');
    return `<aside class="animate-tapa relative flex flex-col items-center justify-center gap-4 bg-gradient-to-br ${fondo} p-8 text-center text-white sm:w-72 sm:shrink-0">
      ${d.imagen ? `<img src="${esc(d.imagen)}" alt="" class="size-40 rounded-3xl bg-white object-cover shadow-xl ring-4 ring-white/30">` : `<span class="inline-flex size-24 items-center justify-center rounded-3xl bg-white/20 ring-4 ring-white/30">${icono}</span>`}
      <div><h2 class="font-display text-xl font-extrabold leading-tight">${esc(d.titulo)}</h2>${d.subtitulo ? `<p class="mt-1 text-sm text-white/80">${esc(d.subtitulo)}</p>` : ''}</div>
      <div class="flex flex-wrap justify-center gap-1.5">${d.estados.join('')}</div>
      ${d.cifras.length ? `<dl class="grid w-full gap-2">${d.cifras.map((c) => `<div class="rounded-2xl bg-white/15 px-3 py-2"><dt class="text-xs font-bold uppercase tracking-wider text-white/75">${esc(c.etiqueta)}</dt><dd class="font-display text-xl font-extrabold [&_*]:!text-white">${c.html}</dd></div>`).join('')}</dl>` : ''}
    </aside>`;
  }
  const botonX = '<button type="button" data-cerrar class="absolute right-3 top-3 z-10 rounded-xl p-2 text-slate-500 transition hover:bg-slate-100" aria-label="Cerrar">' + I.x + '</button>';
  async function ver(id) {
    const { ok, datos: d } = await llamar(ruta('/' + id));
    if (!ok) return window.TFtoast(d.mensaje || 'No se pudo cargar', false);
    const izq = lateral(d);
    const der = `<div class="relative flex min-w-0 flex-1 flex-col">${botonX}
      <div class="flex-1 space-y-5 overflow-y-auto p-6 pt-12"><dl class="grid gap-3 sm:grid-cols-2">${d.datos.map((x, i) => `<div class="${d.datos.length % 2 && i === d.datos.length - 1 ? "sm:col-span-2 " : ""}rounded-2xl bg-slate-50 p-3.5 text-center transition hover:-translate-y-0.5 hover:bg-violeta-50"><dt class="flex items-center justify-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-slate-500"><span class="text-violeta-600">${I[x.icono] || ""}</span>${esc(x.etiqueta)}</dt><dd class="mt-1 break-words text-sm font-bold text-ciruela-900">${x.html}</dd></div>`).join('')}</dl>
      ${d.secciones.map((s) => `<section class="text-center"><h3 class="mb-2 inline-flex items-center justify-center gap-2 font-display text-sm font-extrabold text-ciruela-900"><span class="text-violeta-600">${I[s.icono] || ""}</span>${esc(s.titulo)}</h3>${s.html}</section>`).join('')}</div>
      <div class="flex justify-center gap-2 border-t border-slate-100 p-4">${d.puede.editar ? '<button type="button" data-ed class="inline-flex items-center gap-2 rounded-2xl bg-violeta-600 px-5 py-2.5 text-sm font-extrabold text-white hover:bg-naranja-500">' + I.pencil + T.editar + '</button>' : ''}<button type="button" data-cerrar class="rounded-2xl border-2 border-ciruela-900/15 px-5 py-2.5 text-sm font-extrabold hover:bg-slate-50">Cerrar</button></div></div>`;
    const m = abrirModal(`<div class="flex max-h-[94dvh] flex-col overflow-y-auto sm:flex-row sm:overflow-hidden">${izq}${der}</div>`);
    const ed = $('[data-ed]', m.caja); if (ed) ed.addEventListener('click', () => { m.cerrar(); formulario(d); });
  }

  // ---------- Formulario (nuevo / editar) ----------
  function campoHtml(c, v, ancho) {
    const base = 'w-full rounded-xl border-2 border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-violeta-600';
    const id = 'c-' + c.name; v = v ?? '';
    let input;
    if (c.tipo === 'select') input = `<select id="${id}" name="${c.name}" class="${base}"><option value="">${c.req ? 'Elige…' : 'Sin dato'}</option>${c.opciones.map((o) => `<option value="${esc(o[0])}" ${String(v) === String(o[0]) ? 'selected' : ''}>${esc(o[1])}</option>`).join('')}</select>`;
    else if (c.tipo === 'textarea') input = `<textarea id="${id}" name="${c.name}" rows="3" class="${base}">${esc(v)}</textarea>`;
    else if (c.tipo === 'checkbox') return `<label class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm font-bold sm:col-span-2"><input type="checkbox" name="${c.name}" ${Number(v) ? 'checked' : ''} class="size-5 accent-violeta-600">${esc(c.label)}</label>`;
    else input = `<input id="${id}" name="${c.name}" type="${c.tipo === 'number' ? 'number' : c.tipo === 'password' ? 'password' : 'text'}" ${c.tipo === 'number' ? 'step="any"' : ''} ${c.tipo === 'password' ? 'autocomplete="new-password"' : ''} value="${c.tipo === 'password' ? '' : esc(v)}" class="${base}">`;
    const largo = ancho || c.tipo === 'textarea' || ['description', 'short_description'].includes(c.name) ? ' sm:col-span-2' : '';
    return `<div class="${largo}"><label for="${id}" class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500">${esc(c.label)}${c.req ? ' <span class="text-rose-600">*</span>' : ''}</label>${input}<p data-err="${c.name}" class="mt-1 text-xs font-bold text-rose-600"></p></div>`;
  }

  function formulario(reg) {
    const editar = !!reg, fondo = FONDOS[cfg.color] || FONDOS.violeta, v = reg ? reg.valores : {};
    const izq = editar ? lateral(reg) : `<aside class="animate-tapa flex flex-col items-center justify-center gap-4 bg-gradient-to-br ${fondo} p-8 text-center text-white sm:w-72 sm:shrink-0"><span class="inline-flex size-24 items-center justify-center rounded-3xl bg-white/20 ring-4 ring-white/30">${I.plus.replace('size-5', 'size-12')}</span>
      <h2 class="font-display text-xl font-extrabold">${T.nuevo}</h2><p class="text-sm text-white/80">Completa los datos. Los campos con * son obligatorios.</p></aside>`;
    const ancho = (c, i) => { // un campo que quedaría solo en su fila ocupa todo el ancho
      const solo = (x) => x.tipo === 'checkbox' || x.tipo === 'textarea' || ['description', 'short_description'].includes(x.name);
      if (solo(c)) return false; let col = 0; for (let k = 0; k < i; k++) col = solo(cfg.campos[k]) ? 0 : (col + 1) % 2;
      const sig = cfg.campos[i + 1]; return col === 0 && (!sig || solo(sig));
    };
    const der = `<form data-form class="relative flex min-w-0 flex-1 flex-col" novalidate>${botonX}
      <div class="grid flex-1 content-start gap-4 overflow-y-auto p-6 pt-12 sm:grid-cols-2">${cfg.campos.map((c, i) => campoHtml(c, editar ? v[c.name] : (c.defecto ? 1 : ''), ancho(c, i))).join('')}<p data-err="_general" class="text-sm font-bold text-rose-600 sm:col-span-2"></p></div>
      <div class="flex justify-center gap-2 border-t border-slate-100 p-4"><button type="button" data-cerrar class="rounded-2xl border-2 border-ciruela-900/15 px-5 py-2.5 text-sm font-extrabold hover:bg-slate-50">Cancelar</button><button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-violeta-600 px-6 py-2.5 text-sm font-extrabold text-white hover:bg-naranja-500">${I['check-circle']}${editar ? 'Guardar cambios' : 'Crear ' + T.n}</button></div></form>`;
    const m = abrirModal(`<div class="flex max-h-[94dvh] flex-col overflow-y-auto sm:flex-row sm:overflow-hidden">${izq}${der}</div>`);
    const f = $('[data-form]', m.caja);
    f.addEventListener('submit', async (e) => {
      e.preventDefault();
      const d = {}; if (editar) d.id = reg.id;
      cfg.campos.forEach((c) => { const el = f.elements[c.name]; d[c.name] = c.tipo === 'checkbox' ? el.checked : el.value; });
      $$('[data-err]', f).forEach((p) => { p.textContent = ''; });
      const r = await llamar(ruta(), 'POST', d);
      if (r.ok) { window.TFtoast('Guardado correctamente'); setTimeout(() => location.reload(), 500); return; }
      Object.entries(r.datos.errores || { _general: 'No se pudo guardar.' }).forEach(([k, msg]) => { const p = $(`[data-err="${k}"]`, f); if (p) p.textContent = msg; });
    });
  }

  if (cfg && new URLSearchParams(location.search).get("nuevo") === "1" && cfg.puede.crear) formulario(null);
  if (cfg) {
    document.addEventListener('click', async (e) => {
      const b = e.target.closest('[data-ver],[data-editar],[data-borrar],[data-nuevo]'); if (!b) return;
      if (b.hasAttribute('data-nuevo')) return formulario(null);
      if (b.dataset.ver) return ver(b.dataset.ver);
      if (b.dataset.editar) { const r = await llamar(ruta('/' + b.dataset.editar)); return r.ok ? formulario(r.datos) : window.TFtoast('No se pudo cargar', false); }
      if (b.dataset.borrar && await confirmar({ titulo: T.borrar, texto: `Se borrará «${b.dataset.nombre}». Esta acción no se puede deshacer.` })) {
        const r = await llamar(ruta('/' + b.dataset.borrar + '/borrar'), 'POST', {});
        window.TFtoast(r.datos.mensaje || 'Listo', r.ok);
        if (r.ok) setTimeout(() => location.reload(), 500);
      }
    });
  }

  // ---------- Buscador Ctrl K ----------
  const paleta = $('#paleta'), pq = $('#paleta-q'), pl = $('#paleta-lista');
  let t, sel = 0;
  function cerrarPaleta() { paleta.classList.add('oculto'); }
  function abrirPaleta() { paleta.classList.remove('oculto'); pq.value = ''; pq.focus(); buscar(''); }
  async function buscar(q) {
    const d = await (await fetch(TF.url + 'panel/buscar?q=' + encodeURIComponent(q), { credentials: 'same-origin' })).json();
    const items = [...d.modulos.map((m) => ({ ...m, tipo: 'Módulo', titulo: m.etiqueta })), ...d.registros.map((r) => ({ ...r, tipo: r.modulo, icono: r.icono }))];
    sel = 0;
    pl.innerHTML = items.length ? items.map((x, i) => `<li><a href="${esc(x.url)}" data-i="${i}" class="flex items-center gap-3 rounded-2xl px-4 py-3 ${i === 0 ? 'bg-violeta-50' : ''} hover:bg-violeta-50"><span class="inline-flex size-9 items-center justify-center rounded-xl bg-violeta-100 text-violeta-700">${I.search}</span><span class="flex-1 font-bold text-ciruela-900">${esc(x.titulo)}</span><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-600">${esc(x.tipo)}</span></a></li>`).join('')
      : '<li class="p-8 text-center text-sm font-semibold text-slate-500">Sin resultados. Prueba con otra palabra.</li>';
  }
  $$('[data-paleta-abrir]').forEach((b) => b.addEventListener('click', abrirPaleta));
  document.addEventListener('keydown', (e) => { if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); paleta.classList.contains('oculto') ? abrirPaleta() : cerrarPaleta(); } });
  paleta.addEventListener('mousedown', (e) => { if (e.target === paleta) cerrarPaleta(); });
  pq.addEventListener('input', () => { clearTimeout(t); t = setTimeout(() => buscar(pq.value.trim()), 180); });
  pq.addEventListener('keydown', (e) => {
    const l = $$('a', pl); if (!l.length) return;
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); sel = (sel + (e.key === 'ArrowDown' ? 1 : -1) + l.length) % l.length; l.forEach((a, i) => a.classList.toggle('bg-violeta-50', i === sel)); }
    if (e.key === 'Enter') { e.preventDefault(); l[sel].click(); }
  });
})();
