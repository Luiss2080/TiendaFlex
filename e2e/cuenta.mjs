// Menú de cuenta con sesión iniciada (escritorio y celular). Uso: node e2e/cuenta.mjs <carpeta>
import { abrir, entrar, BASE } from './sesion.mjs';
const dir = process.argv[2];
for (const [w, h] of [[1440, 700], [390, 800]]) {
  const { b, page } = await abrir(w, h);
  await entrar(page);
  await page.goto(BASE + '/', { waitUntil: 'networkidle' });
  if (w < 600) await page.click('[data-menu-abrir]');
  await page.click('[data-cuenta-boton], [aria-label*="uenta"]').catch(() => {});
  await page.waitForTimeout(500);
  await page.screenshot({ path: `${dir}/q-cuenta-${w}.png` });
  await b.close();
}
