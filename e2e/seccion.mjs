// Captura una sección tras desplazarse hasta ella. Uso: node e2e/seccion.mjs <selector> <salida> [ancho]
import { abrir, BASE } from './sesion.mjs';
const [sel, out, w = '1440'] = process.argv.slice(2);
const { b, page, errores } = await abrir(+w, 900);
await page.goto(BASE + '/', { waitUntil: 'networkidle' });
const el = page.locator(sel).first();
await el.scrollIntoViewIfNeeded(); await page.mouse.wheel(0, 200); await page.waitForTimeout(2200);
await el.screenshot({ path: out });
console.log(await page.evaluate(() => [...document.querySelectorAll('.revelar:not(.visto)')].length), 'sin revelar');
if (errores.length) console.log('ERRORES:', errores.join(' | '));
await b.close();
