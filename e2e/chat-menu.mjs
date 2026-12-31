// Comprueba header (grupos y cajón), chat de Flexi y pie. Uso: TF_URL=http://127.0.0.1:PUERTO node e2e/chat-menu.mjs
import { abrir, BASE } from './sesion.mjs';
let fallos = 0;
const ok = (c, m) => { console.log((c ? 'OK  ' : 'FALLA ') + m); if (!c) fallos++; };

// Escritorio
const d = await abrir(1440, 900);
const p = d.page;
await p.goto(BASE + '/', { waitUntil: 'networkidle' });
const boton = p.locator('[data-grupo-boton][aria-controls="grupo-ayuda"]');
await boton.click();
ok(await boton.getAttribute('aria-expanded') === 'true', 'el grupo Ayuda se abre con clic');
ok(await p.locator('#grupo-ayuda a').count() >= 3, 'el panel lista ítems con enlace');
ok(await p.locator('#grupo-ayuda a span.rounded-xl svg').count() >= 3, 'cada ítem lleva icono');
await p.keyboard.press('Escape');
ok(await boton.getAttribute('aria-expanded') === 'false', 'Escape cierra el grupo');

await p.click('[data-chat-abrir]');
const v = p.locator('[data-chat-ventana]');
ok(await v.isVisible(), 'el chat abre');
const caja = await v.boundingBox();
ok(caja.width > 700 && caja.height > 500, `ventana grande de escritorio (${Math.round(caja.width)}×${Math.round(caja.height)})`);
ok(await p.locator('[data-faq]').count() >= 6, 'lista de preguntas frecuentes');
await p.click('[data-faq="1"]');
await p.waitForFunction(() => document.querySelectorAll('[data-chat-mensajes] > div').length >= 3 && !document.querySelector('[data-chat-mensajes] [role=status]'), null, { timeout: 5000 });
ok((await p.locator('[data-chat-mensajes]').innerText()).includes('simulados'), 'responde «Cómo pagar» y rotula el pago como simulado');
ok(await p.locator('[data-faq="1"]').getAttribute('aria-current') === 'true', 'marca la pregunta actual');
await p.click('[data-chat-siguiente]');
await p.waitForFunction(() => document.querySelectorAll('[data-chat-mensajes] > div').length >= 5 && !document.querySelector('[data-chat-mensajes] [role=status]'), null, { timeout: 5000 });
ok(await p.locator('[data-faq="2"]').getAttribute('aria-current') === 'true', '«Siguiente pregunta» avanza');
ok(await p.locator('[data-chat-whatsapp]').getAttribute('href').then((h) => h.startsWith('https://wa.me/')), 'botón de WhatsApp dentro del chat');
await p.keyboard.press('Escape');
ok(await v.isHidden(), 'Escape cierra el chat');

// Pie
await p.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
await p.waitForTimeout(800);
ok(await p.locator('footer ul[aria-label^="Redes"] a').count() >= 5, 'pie con al menos 5 redes');
ok((await p.locator('[data-atencion-etiqueta]').innerText()).match(/Atendiendo ahora|Cerrado ahora/), 'insignia de atención');
ok(await p.locator('footer a[href*="/legal/"]').count() === 3, 'tres enlaces legales');
await p.fill('[data-wa-texto]', 'una polera talla M');
await p.evaluate(() => { window.open = (u) => { window.__wa = u; }; });
await p.click('[data-wa-form] button[type=submit]');
const url = await p.evaluate(() => window.__wa || '');
ok(url.includes('wa.me') && decodeURIComponent(url).includes('necesito una polera talla M'), 'el pie envía «Necesito…» a WhatsApp');
ok(d.errores.length === 0, 'sin errores de consola (escritorio) ' + d.errores.join(' | '));
await d.b.close();

// Celular
const m = await abrir(390, 800);
const q = m.page;
await q.goto(BASE + '/', { waitUntil: 'networkidle' });
await q.click('[data-menu-abrir]');
ok(await q.locator('#menu-movil').isVisible(), 'el cajón del celular abre');
await q.locator('#menu-movil summary:has-text("Entrega")').click();
ok(await q.locator('#menu-movil details[open]').count() >= 1, 'los grupos se pliegan y despliegan');
await q.keyboard.press('Escape');
ok(await q.locator('#menu-movil').isHidden(), 'Escape cierra el cajón');
await q.click('[data-chat-abrir]');
const c = await q.locator('[data-chat-ventana]').boundingBox();
ok(c.width === 390 && c.height === 800, 'el chat ocupa toda la pantalla en celular');
ok((await q.locator('[data-chat-ventana] header').boundingBox()).y === 0, 'cabecera fija arriba');
const desborde = await q.evaluate(() => document.documentElement.scrollWidth > innerWidth);
ok(!desborde, 'sin desborde horizontal');
ok(m.errores.length === 0, 'sin errores de consola (celular) ' + m.errores.join(' | '));
await m.b.close();
console.log(fallos ? `${fallos} fallo(s)` : 'Todo en orden');
process.exit(fallos ? 1 : 0);
