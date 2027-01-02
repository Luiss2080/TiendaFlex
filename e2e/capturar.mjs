// Captura todas las pantallas a 1440 y 390 px y avisa de desbordes y errores de consola.
// Uso: node e2e/capturar.mjs <carpeta> [filtro]
import { mkdirSync } from 'node:fs';
import { abrir, entrar, BASE } from './sesion.mjs';

const salida = process.argv[2] || 'capturas';
const filtro = process.argv[3] || '';
mkdirSync(salida, { recursive: true });
const web = { inicio: '/', tienda: '/tienda', producto: '/producto/zapatilla-urbana-camba', carrito: '/carrito', checkout: '/checkout', seguimiento: '/seguimiento', nosotros: '/nosotros', contacto: '/contacto', legal: '/legal/privacidad', error404: '/nada', login: '/login' };
const panel = ['', 'pedidos', 'pagos', 'clientes', 'productos', 'categorias', 'marcas', 'zonas', 'resenas', 'mensajes', 'usuarios'];

async function foto(page, nombre) {
  await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 60)); } scrollTo(0, 0); });
  await page.waitForTimeout(2800); // respaldo de las animaciones de entrada (2,5 s)
  const alto = await page.evaluate(() => document.body.scrollHeight);
  const ancho = page.viewportSize().width;
  await page.screenshot({ path: `${salida}/${nombre}-${ancho}.jpg`, quality: 60, type: 'jpeg', fullPage: true, clip: { x: 0, y: 0, width: ancho, height: Math.min(alto, ancho < 600 ? 5000 : 4600) } });
  if (await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1)) console.log('DESBORDE', nombre, ancho);
}

for (const [ancho, alto] of [[1440, 900], [390, 844]]) {
  const { b, page, errores } = await abrir(ancho, alto);
  // Capturas estables: sin movimiento y con el aviso de cookies ya aceptado.
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await page.addInitScript(() => localStorage.setItem('tf-cookies', '1'));
  await page.goto(BASE + '/tienda');
  await page.locator('[data-agregar]:not([disabled])').first().click().catch(() => {});
  await page.waitForTimeout(500);
  for (const [n, ruta] of Object.entries(web)) {
    if (filtro && !n.startsWith(filtro)) continue;
    await page.goto(BASE + ruta, { waitUntil: 'networkidle' });
    await foto(page, n);
  }
  if (!filtro || filtro.startsWith('panel')) {
    await entrar(page, 'ADMIN');
    for (const m of panel) {
      await page.goto(`${BASE}/panel${m ? '/m/' + m : ''}`, { waitUntil: 'networkidle' });
      await foto(page, `panel-${m || 'resumen'}`);
    }
  }
  console.log(ancho, 'errores:', errores.slice(0, 5));
  await b.close();
}
