// Recorre los diez módulos (lista, Ver, Editar, Borrar, Nuevo) con los tres roles en 1440 y 390; captura y mide alineación y desborde.
// Uso: node e2e/auditoria.mjs <carpeta>
import { abrir, entrar, BASE } from './sesion.mjs';
const dir = process.argv[2];
const MODULOS = { ADMIN: ['pedidos', 'pagos', 'clientes', 'resenas', 'productos', 'categorias', 'marcas', 'zonas', 'mensajes', 'usuarios'], VENTAS: ['pedidos', 'pagos', 'clientes', 'resenas', 'mensajes'], ALMACEN: ['productos', 'categorias', 'marcas', 'zonas'] };
const informe = [];
const medir = () => {
  const out = { desborde: document.documentElement.scrollWidth > innerWidth + 1, cortados: [], zigzag: [] };
  document.querySelectorAll('main h1, main h2, main h3, main p, main td, main th, main a, main button, main span').forEach((el) => {
    const cs = getComputedStyle(el);
    if (cs.overflow === 'hidden' && cs.textOverflow === 'ellipsis') return; // truncado a propósito
    if (el.children.length === 0 && el.scrollWidth > el.clientWidth + 2 && el.clientWidth > 0 && cs.display !== 'inline') out.cortados.push((el.textContent || '').trim().slice(0, 30));
  });
  const filas = [...document.querySelectorAll('main tbody tr')];
  const cols = filas[0] ? filas[0].children.length : 0;
  for (let c = 0; c < cols; c++) {
    const xs = filas.map((tr) => { const i = tr.children[c] && tr.children[c].querySelector('span.rounded-full, svg'); return i ? Math.round(i.getBoundingClientRect().left) : null; }).filter((x) => x !== null);
    if (xs.length > 1 && Math.max(...xs) - Math.min(...xs) > 3 && c < cols - 1 && document.querySelector('main tbody tr').children[c].querySelector('span.rounded-full.size-10')) out.zigzag.push(`col ${c + 1}: ${Math.max(...xs) - Math.min(...xs)}px`);
  }
  return out;
};
for (const [rol, mods] of Object.entries(MODULOS)) {
  for (const [w, h] of [[1440, 900], [390, 800]]) {
    const { b, page, errores } = await abrir(w, h);
    await entrar(page, rol);
    for (const m of mods) {
      await page.goto(`${BASE}/panel/m/${m}`, { waitUntil: 'networkidle' }); await page.waitForTimeout(350);
      const r = await page.evaluate(medir);
      await page.screenshot({ path: `${dir}/a-${rol}-${m}-${w}.png`, fullPage: true });
      const ventanas = {};
      for (const [clave, sel] of [['ver', '[data-ver]'], ['editar', '[data-editar]'], ['borrar', '[data-borrar]'], ['nuevo', '[data-nuevo]']]) {
        const el = page.locator(sel).first();
        if (!(await el.count()) || !(await el.isVisible())) { ventanas[clave] = 'sin botón'; continue; }
        await el.click(); await page.waitForSelector('#modales [role=dialog]', { timeout: 5000 }).catch(() => {}); await page.waitForTimeout(450);
        const caja = page.locator('#modales [role=dialog]').last();
        const med = await page.evaluate(() => { const d = [...document.querySelectorAll('#modales [role=dialog]')].pop(); if (!d) return null; const aside = d.querySelector('aside'); const der = aside && aside.nextElementSibling; return { ancho: d.clientWidth, desb: d.scrollWidth > d.clientWidth + 1, vacioDer: der ? Math.round(100 - (der.querySelector('dl,form .grid')?.getBoundingClientRect().height || 0) / Math.max(1, der.getBoundingClientRect().height) * 100) : null }; });
        ventanas[clave] = med ? (med.desb ? 'DESBORDA' : 'ok') : 'no abre';
        if (w === 1440 || clave === 'ver') await page.screenshot({ path: `${dir}/w-${rol}-${m}-${clave}-${w}.png` });
        await page.keyboard.press('Escape'); await page.waitForTimeout(200);
      }
      informe.push({ rol, w, m, desborde: r.desborde, cortados: r.cortados.slice(0, 3), zigzag: r.zigzag, ventanas });
    }
    if (errores.length) informe.push({ rol, w, errores: errores.slice(0, 3) });
    await b.close();
  }
}
for (const i of informe) console.log(JSON.stringify(i));
