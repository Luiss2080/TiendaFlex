// Captura una URL con Chromium propio. Uso: node e2e/captura.mjs <url> <salida.png> [ancho] [alto] [completa]
import { chromium } from 'playwright';
const [url, out, w = '1366', h = '900', completa = ''] = process.argv.slice(2);
const b = await chromium.launch();
const p = await b.newPage({ viewport: { width: +w, height: +h } });
const errores = [];
p.on('console', m => m.type() === 'error' && errores.push(m.text()));
p.on('pageerror', e => errores.push(String(e)));
await p.goto(url, { waitUntil: 'networkidle' });
await p.evaluate(async()=>{for(let y=0;y<document.body.scrollHeight;y+=500){window.scrollTo(0,y);await new Promise(r=>setTimeout(r,80));}window.scrollTo(0,0);});await p.waitForTimeout(1200);
await p.screenshot({ path: out, fullPage: completa === 'full' });
if (errores.length) console.log('ERRORES DE CONSOLA:', errores.join(' | '));
await b.close();
