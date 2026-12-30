// Capturas de lo que faltaba revisar: páginas públicas, checkout completo, formularios, panel móvil y menús.
import { abrir, entrar, BASE } from './sesion.mjs';
const dir = process.argv[2];
const { b, page, errores } = await abrir(1440, 900);
const cap = async (n, full = true) => { await page.waitForTimeout(500); await page.screenshot({ path: `${dir}/q-${n}.png`, fullPage: full }); };
await page.goto(BASE + '/producto/zapatilla-urbana-camba', { waitUntil: 'networkidle' }); await cap('producto');
await page.locator('[data-agregar]').first().click(); await page.waitForTimeout(500);
await page.goto(BASE + '/carrito', { waitUntil: 'networkidle' }); await cap('carrito');
await page.goto(BASE + '/checkout', { waitUntil: 'networkidle' });
await page.fill('[name=name]', 'Cliente de Prueba'); await page.fill('[name=phone]', '+591 70000555');
await page.fill('[name=email]', 'prueba@tiendaflex.example'); await page.fill('[name=address]', 'Calle de ejemplo 123, Equipetrol');
const z = page.locator('[name=zone_id]'); if (await z.count()) await z.selectOption({ index: 1 });
await cap('checkout');
await page.click('form[action$=checkout] button'); await page.waitForLoadState('networkidle'); console.log('tras checkout:', page.url());
await cap('pedido-listo');
for (const [n, u] of [['nosotros', '/nosotros'], ['contacto', '/contacto'], ['seguimiento', '/seguimiento'], ['privacidad', '/legal/privacidad']]) { await page.goto(BASE + u, { waitUntil: 'networkidle' }); await cap(n); }
await page.goto(BASE + '/contacto'); await page.fill('[name=name]', 'Cliente de Prueba'); await page.fill('[name=email]', 'prueba@tiendaflex.example');
await page.fill('[name=subject]', 'Consulta de ejemplo'); await page.fill('[name=message]', 'Mensaje de prueba para verificar el formulario.');
await page.click('form button[type=submit]'); await page.waitForLoadState('networkidle'); await cap('contacto-enviado', false);
await page.goto(BASE + '/producto/zapatilla-urbana-camba', { waitUntil: 'networkidle' });
const rf = page.locator('form[action*=resena]'); console.log('form reseña:', await rf.count());
if (await rf.count()) { await rf.locator('[name=author]').fill('Cliente de Prueba'); await rf.locator('[name=comment]').fill('Reseña de prueba, muy buen producto.'); const r = rf.locator('[name=rating]'); await r.selectOption('5'); await rf.locator('button').click(); await page.waitForLoadState('networkidle'); await cap('resena-enviada', false); }
await page.goto(BASE + '/'); await page.hover('[data-mega-boton]'); await page.waitForTimeout(400); await page.screenshot({ path: `${dir}/q-mega.png` });
await b.close();
// móvil: menú desplegado y panel
const m = await abrir(390, 800);
await m.page.goto(BASE + '/', { waitUntil: 'networkidle' }); await m.page.click('[data-menu-abrir]'); await m.page.waitForTimeout(400); await m.page.screenshot({ path: `${dir}/q-menu-movil.png` });
await entrar(m.page);
for (const r of ['', 'm/pedidos', 'm/productos']) { await m.page.goto(`${BASE}/panel/${r}`, { waitUntil: 'networkidle' }); await m.page.waitForTimeout(400); await m.page.screenshot({ path: `${dir}/q-panel-mov-${r.replace('/', '_') || 'inicio'}.png`, fullPage: true }); }
await m.page.click('[data-menu-panel]'); await m.page.waitForTimeout(400); await m.page.screenshot({ path: `${dir}/q-panel-menu-mov.png` });
console.log('desborde panel móvil:', await m.page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1));
console.log('ERRORES:', [...errores, ...m.errores].join(' | ') || 'ninguno');
await m.b.close();
// Limpia lo que creó este recorrido (pedido, pago, reseña y mensaje de prueba).
import { execFileSync } from 'node:child_process';
console.log(execFileSync('php', ['bin/limpiar-pruebas.php'], { encoding: 'utf8' }).trim());
