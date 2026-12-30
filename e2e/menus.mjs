// Capturas de los menús del header. Uso: node e2e/menus.mjs <carpeta>
import { abrir, BASE } from './sesion.mjs';
const dir = process.argv[2];
const d = await abrir(1440, 700);
await d.page.goto(BASE + '/', { waitUntil: 'networkidle' });
await d.page.hover('[data-mega-boton]'); await d.page.waitForTimeout(500); await d.page.screenshot({ path: `${dir}/r-mega.png`, clip: { x: 0, y: 0, width: 1440, height: 420 } });
await d.page.mouse.move(700, 600); await d.page.waitForTimeout(400);
await d.page.click('[data-cuenta-boton]'); await d.page.waitForTimeout(400); await d.page.screenshot({ path: `${dir}/r-cuenta.png`, clip: { x: 0, y: 0, width: 1440, height: 420 } });
console.log('errores:', d.errores.join(' | ') || 'ninguno'); await d.b.close();
const m = await abrir(390, 800);
await m.page.goto(BASE + '/', { waitUntil: 'networkidle' }); await m.page.click('[data-menu-abrir]'); await m.page.waitForTimeout(500);
await m.page.screenshot({ path: `${dir}/r-menu-movil.png` }); await m.b.close();
