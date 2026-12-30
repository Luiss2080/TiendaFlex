// Verifica restricciones por rol. Uso: node e2e/roles.mjs
import { abrir, entrar, BASE } from './sesion.mjs';
for (const [rol, si, no] of [['VENTAS', 'pedidos', 'productos'], ['ALMACEN', 'productos', 'pedidos']]) {
  const { b, page } = await abrir();
  await entrar(page, rol);
  const a = await page.goto(`${BASE}/panel/m/${si}`); const c = await page.goto(`${BASE}/panel/m/${no}`);
  console.log(rol, `${si}=${a.status()}`, `${no}=${c.status()}`);
  await b.close();
}
