// Busca tarjetas (con título y texto) cuyo contenido no esté centrado. Uso: node e2e/centrado.mjs [ancho]
import { abrir, BASE } from './sesion.mjs';
const w = +(process.argv[2] || 1440);
const PAGINAS = ['/', '/tienda', '/tienda/categoria/ropa', '/producto/zapatilla-urbana-camba', '/nosotros', '/contacto', '/legal/privacidad', '/legal/terminos', '/legal/cookies', '/seguimiento', '/carrito', '/login'];
const { b, page } = await abrir(w, 900);
let total = 0;
for (const p of PAGINAS) {
  await page.goto(BASE + p, { waitUntil: 'networkidle' });
  await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 60)); } });
  const mal = await page.evaluate(() => {
    const out = [];
    const caja = (n) => { const r = document.createRange(); r.selectNodeContents(n); return r.getBoundingClientRect(); };
    document.querySelectorAll('main *, section *').forEach((card) => {
      if (card.closest('footer, header, nav, #flexi-chat, form, details, table, ul > li > a')) return;
      const cs = getComputedStyle(card);
      if (!/rounded-(2xl|3xl|\[)/.test(card.className || '') || cs.display === 'inline') return;
      const t = card.querySelector(':scope > h2, :scope > h3, :scope > h4, :scope > div > h3, :scope > div > h4, :scope > div > h2');
      const x = card.querySelector(':scope > p, :scope > div > p');
      if (!t || !x) return;
      const cr = card.getBoundingClientRect(); if (cr.width < 120 || cr.width > innerWidth * 0.9) return;
      const mid = cr.left + cr.width / 2;
      for (const n of [t, x]) { const r = caja(n); const m = r.left + r.width / 2; if (Math.abs(m - mid) > 14) { out.push((t.textContent || '').trim().slice(0, 28) + ' | ' + n.tagName + ' ' + Math.round(m - mid) + 'px'); break; } }
    });
    return [...new Set(out)];
  });
  total += mal.length; console.log(p, mal.length ? mal : 'ok');
}
await b.close(); process.exit(total ? 1 : 0);
