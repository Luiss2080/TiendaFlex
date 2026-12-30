// Captura el modal Ver, el de editar y el de borrar del panel. Uso: node e2e/modal-caps.mjs <carpeta> <slug> [ancho]
import { abrir, entrar, BASE } from './sesion.mjs';
const [dir, slug, w = '1440'] = process.argv.slice(2);
const { b, page, errores } = await abrir(+w, +w < 600 ? 800 : 900);
await entrar(page);
await page.goto(`${BASE}/panel/m/${slug}`, { waitUntil: 'networkidle' });
await page.locator('[data-ver]').first().click(); await page.waitForTimeout(700);
await page.screenshot({ path: `${dir}/m-ver-${slug}-${w}.png` });
await page.keyboard.press('Escape');
const ed = page.locator('[data-editar]').first();
if (await ed.count()) { await ed.click(); await page.waitForTimeout(600); await page.screenshot({ path: `${dir}/m-edit-${slug}-${w}.png` }); await page.keyboard.press('Escape'); }
const bo = page.locator('[data-borrar]').first();
if (await bo.count()) { await bo.click(); await page.waitForTimeout(500); await page.screenshot({ path: `${dir}/m-borrar-${slug}-${w}.png` }); await page.keyboard.press('Escape'); }
const nu = page.locator('[data-nuevo]').first();
if (await nu.count()) { await nu.click(); await page.waitForTimeout(600); await page.screenshot({ path: `${dir}/m-nuevo-${slug}-${w}.png` }); await page.keyboard.press('Escape'); }
await page.keyboard.press('Control+k'); await page.waitForTimeout(500); await page.screenshot({ path: `${dir}/m-paleta-${w}.png` });
if (errores.length) console.log('ERRORES:', errores.join(' | '));
await b.close();
