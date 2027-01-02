/* TiendaFlex: comportamiento del sitio público (sin dependencias). */
(function () {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const TF = window.TF || { url: '/', csrf: '' };
  const csrf = () => TF.csrf || ($('meta[name="csrf-token"]') || {}).content || '';
  const esc = (t) => String(t ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  window.TFutil = { $, $$, esc, csrf };

  async function post(ruta, datos) {
    const r = await fetch(TF.url + ruta, {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest' },
      body: JSON.stringify(datos),
    });
    return { ok: r.ok, datos: await r.json().catch(() => ({})) };
  }
  window.TFpost = post;

  function toast(texto, ok = true) {
    const caja = $('#toasts'); if (!caja) return;
    const t = document.createElement('div');
    t.className = 'animate-entrar pointer-events-auto flex items-center gap-2 rounded-2xl px-5 py-3 text-sm font-bold text-white shadow-2xl ' + (ok ? 'bg-ciruela-900' : 'bg-rose-600');
    t.setAttribute('role', 'status');
    t.textContent = texto;
    caja.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transition = 'opacity .3s'; setTimeout(() => t.remove(), 300); }, 2600);
  }
  window.TFtoast = toast;

  // Aparición al desplazarse
  const revelar = $$('.revelar');
  if ('IntersectionObserver' in window && revelar.length) {
    const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('visto'); io.unobserve(e.target); } }), { threshold: 0.12 });
    revelar.forEach((el) => io.observe(el));
    setTimeout(() => revelar.forEach((el) => el.classList.add('visto')), 2500);
  } else { revelar.forEach((el) => el.classList.add('visto')); }

  // Avisos
  $$('[data-flash]').forEach((f) => setTimeout(() => f.remove(), 6000));
  document.addEventListener('click', (e) => { const b = e.target.closest('[data-cerrar-flash]'); if (b) b.closest('[data-flash]').remove(); });


  // Buscador con sugerencias
  const bus = $('[data-buscador]');
  if (bus) {
    const panel = $('[data-buscar-panel]', bus), entrada = $('[data-buscar-entrada]', bus), lista = $('[data-buscar-lista]', bus);
    let t;
    const cerrar = () => panel.classList.add('oculto');
    $('[data-buscar-abrir]', bus).addEventListener('click', () => { panel.classList.toggle('oculto'); if (!panel.classList.contains('oculto')) entrada.focus(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') cerrar(); });
    // Ctrl K (o Cmd K) abre el buscador desde cualquier parte de la tienda.
    document.addEventListener('keydown', (e) => {
      if (!(e.ctrlKey || e.metaKey) || e.key.toLowerCase() !== 'k' || $('#paleta')) return;
      e.preventDefault(); panel.classList.remove('oculto'); entrada.focus();
    });
    document.addEventListener('click', (e) => { if (!bus.contains(e.target)) cerrar(); });
    entrada.addEventListener('input', () => {
      clearTimeout(t);
      const q = entrada.value.trim();
      if (q.length < 2) { lista.innerHTML = ''; return; }
      t = setTimeout(async () => {
        const r = await (await fetch(TF.url + 'api/buscar?q=' + encodeURIComponent(q))).json();
        lista.innerHTML = r.resultados.length ? r.resultados.map((p) =>
          `<li><a href="${esc(p.url)}" class="flex items-center gap-3 rounded-2xl p-2 hover:bg-violeta-50"><img src="${esc(p.imagen)}" alt="" class="size-12 rounded-xl bg-violeta-50 object-cover"><span class="min-w-0 flex-1"><span class="block truncate text-sm font-bold text-ciruela-900">${esc(p.nombre)}</span><span class="text-xs text-slate-500">${esc(p.categoria)}</span></span><span class="whitespace-nowrap text-sm font-extrabold text-violeta-700">${esc(p.precio)}</span></a></li>`).join('')
          : '<li class="p-4 text-center text-sm text-slate-500">No encontramos «' + esc(q) + '». Prueba con otra palabra.</li>';
      }, 220);
    });
  }

  // Agregar al carrito
  function contador(n) { $$('[data-carrito-contador]').forEach((c) => { c.textContent = n; }); }
  document.addEventListener('click', async (e) => {
    const b = e.target.closest('[data-agregar]'); if (!b) return;
    const cant = $('[data-cantidad]') && b.hasAttribute('data-con-cantidad') ? parseInt($('[data-cantidad]').value, 10) || 1 : 1;
    b.disabled = true;
    const r = await post('carrito/agregar', { product_id: +b.dataset.agregar, quantity: cant });
    b.disabled = false;
    toast(r.datos.mensaje || 'Listo', r.ok);
    if (r.ok) contador(r.datos.cantidad);
  });

  // Carrito: cantidades, quitar y zona
  $$('[data-qty]').forEach((c) => {
    const id = +c.dataset.id, inp = $('input', c);
    const guardar = async (q) => { await post('carrito/actualizar', { product_id: id, quantity: q }); location.reload(); };
    $('[data-menos]', c).addEventListener('click', () => guardar(Math.max(0, (+inp.value || 1) - 1)));
    $('[data-mas]', c).addEventListener('click', () => guardar((+inp.value || 1) + 1));
    inp.addEventListener('change', () => guardar(+inp.value || 0));
  });
  $$('[data-quitar]').forEach((b) => b.addEventListener('click', async () => { await post('carrito/quitar', { product_id: +b.dataset.quitar }); location.reload(); }));
  const zonaCarrito = $('[data-zona-carrito]');
  if (zonaCarrito) zonaCarrito.addEventListener('change', async () => { await post('carrito/actualizar', { zona_id: +zonaCarrito.value }); location.reload(); });

  // Cantidad en la ficha
  const cantidad = $('[data-cantidad]');
  if (cantidad) {
    const max = +cantidad.max || 20;
    $('[data-cant-menos]').addEventListener('click', () => { cantidad.value = Math.max(1, (+cantidad.value || 1) - 1); });
    $('[data-cant-mas]').addEventListener('click', () => { cantidad.value = Math.min(max, (+cantidad.value || 1) + 1); });
  }

  // Flex Hora: ventana de entrega por zona y presupuesto
  const flex = $('[data-flex]');
  if (flex) {
    const zona = $('[data-flex-zona]', flex), pres = $('[data-flex-presupuesto]', flex), valor = $('[data-flex-valor]', flex), out = $('[data-flex-resultado]', flex);
    let t;
    const calcular = async () => {
      valor.textContent = 'Bs\u00A0' + pres.value;
      const r = await fetch(TF.url + 'api/flex?zona=' + zona.value + '&presupuesto=' + pres.value);
      const d = await r.json();
      $$('[data-anillo]', flex).forEach((a) => { const on = +a.dataset.anillo === d.anillo; a.classList.toggle('opacity-100', on); a.classList.toggle('opacity-25', !on); a.setAttribute('stroke-width', on ? 14 : 3); });
      const pin = $('[data-pin]', flex);
      if (pin && d.anillo) pin.style.transform = `translate(${(d.anillo - 1) * 26 - 60}px, ${(d.anillo % 2 ? -1 : 1) * (10 + d.anillo * 6)}px)`;
      out.innerHTML = `<p class="text-sm font-bold uppercase tracking-widest text-turquesa-400">${d.hoy ? 'Llega hoy' : 'Próxima entrega'}</p>
        <p class="mt-1 font-display text-3xl font-extrabold text-white sm:text-4xl">${esc(d.ventana)}</p>
        <p class="mt-2 text-sm text-violeta-100">${esc(d.zona)} · anillo ${d.anillo} · envío <strong class="whitespace-nowrap text-naranja-400">${esc(d.envio)}</strong> · aprox. ${d.eta} min</p>
        ${d.sugerencias.length ? '<p class="mt-5 text-sm font-bold text-white">Con tu presupuesto (envío incluido) te alcanza:</p><ul class="mt-2 grid gap-2 sm:grid-cols-3">' + d.sugerencias.map((p) => `<li><a href="${esc(p.url)}" class="flex items-center gap-3 rounded-2xl bg-white/10 p-2.5 transition hover:bg-white/20"><img src="${esc(p.imagen)}" alt="" class="size-12 rounded-xl bg-white object-cover"><span class="min-w-0 text-xs font-bold text-white"><span class="line-clamp-2">${esc(p.nombre)}</span><span class="whitespace-nowrap text-naranja-400">${esc(p.precio)}</span></span></a></li>`).join('') + '</ul>' : '<p class="mt-5 text-sm text-violeta-100">Sube el presupuesto para ver sugerencias que sí alcanzan.</p>'}`;
    };
    [zona, pres].forEach((el) => el.addEventListener('input', () => { clearTimeout(t); t = setTimeout(calcular, 150); }));
    calcular();
  }

  // Botones de acceso rápido del login
  $$('[data-rapido]').forEach((b) => b.addEventListener('click', () => {
    $('#correo').value = b.dataset.correo; $('#clave').value = b.dataset.clave;
    $$('[data-rapido]').forEach((x) => x.classList.remove('ring-4', 'ring-naranja-400'));
    b.classList.add('ring-4', 'ring-naranja-400');
    $('#clave').focus();
  }));
})();
