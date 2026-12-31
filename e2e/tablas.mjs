// Comprueba que ninguna tabla del panel necesite scroll horizontal a 1440 (columnas o botones cortados).
import { abrir, entrar, BASE } from './sesion.mjs';
const { b, page } = await abrir(1440, 900);
await entrar(page, 'ADMIN');
let mal = 0;
for (const m of ['pedidos', 'pagos', 'clientes', 'resenas', 'productos', 'categorias', 'marcas', 'zonas', 'mensajes', 'usuarios']) {
  await page.goto(`${BASE}/panel/m/${m}`, { waitUntil: 'networkidle' });
  const r = await page.evaluate(() => { const c = document.querySelector('main .overflow-x-auto'); return c ? c.scrollWidth - c.clientWidth : 0; });
  console.log(m, r > 1 ? `CORTADA ${r}px` : 'ok'); if (r > 1) mal++;
}
await b.close(); process.exit(mal ? 1 : 0);
