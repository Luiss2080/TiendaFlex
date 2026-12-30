// Capturas del panel. Uso: node e2e/panel-caps.mjs <carpeta> [ancho] [alto] rutas...
import { abrir, entrar, BASE } from './sesion.mjs';
const [dir, w = '1440', h = '900', ...rutas] = process.argv.slice(2);
const { b, page, errores } = await abrir(+w, +h);
await entrar(page);
for (const r of rutas) {
  await page.goto(BASE + '/panel' + (r ? '/' + r : ''), { waitUntil: 'networkidle' });
  await page.waitForTimeout(400);
  await page.screenshot({ path: `${dir}/p${w}-${r.replace(/[^a-z]/gi, '_') || 'inicio'}.png`, fullPage: true });
}
if (errores.length) console.log('ERRORES:', errores.join(' | '));
await b.close();
