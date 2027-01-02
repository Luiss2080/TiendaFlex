// Recorrido de extremo a extremo (escritorio y celular). Requiere el servidor en marcha: php -S 127.0.0.1:49800 router.php
import { abrir, entrar, BASE } from './sesion.mjs';

let fallos = 0;
const ok = (c, m) => { console.log(`${c ? 'OK   ' : 'FALLA'} ${m}`); if (!c) fallos++; };

for (const [ancho, alto] of [[1440, 900], [390, 800]]) {
  const { b, page, errores } = await abrir(ancho, alto);
  const mov = ancho < 600;
  await page.goto(BASE + '/', { waitUntil: 'networkidle' });
  ok((await page.locator('h1').count()) === 1, `${ancho}px: portada con un h1`);
  ok(!(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1)), `${ancho}px: sin desborde horizontal`);

  // Chat de Flexi
  await page.locator('[data-chat-abrir]').first().click();
  await page.fill('[data-chat-formulario] input', 'cuánto cuesta el envío');
  await page.keyboard.press('Enter');
  await page.waitForTimeout(1500);
  ok((await page.locator('[data-chat-mensajes] >> text=/anillo|zona|Bs/i').count()) > 0, `${ancho}px: el chat responde sobre el envío`);
  await page.keyboard.press('Escape');

  // Agregar al carrito y comprar con pago simulado
  await page.goto(BASE + '/tienda', { waitUntil: 'networkidle' });
  await page.locator('[data-agregar]:not([disabled])').first().click();
  await page.waitForTimeout(600);
  await page.goto(BASE + '/carrito', { waitUntil: 'networkidle' });
  ok((await page.locator('text=/Bs/').count()) > 0, `${ancho}px: carrito con montos`);

  // Combo Resorte: tres estantes distintos descuentan; compra completa con pago simulado
  for (const cat of ['calzado', 'accesorios', 'tecnologia']) {
    await page.goto(`${BASE}/tienda/categoria/${cat}`, { waitUntil: 'networkidle' });
    await page.locator('[data-agregar]:not([disabled])').first().click();
    await page.waitForTimeout(500);
  }
  await page.goto(BASE + '/checkout', { waitUntil: 'networkidle' });
  ok((await page.locator('text=Combo Resorte').count()) > 0, `${ancho}px: descuento de combo al finalizar`);
  await page.keyboard.press('Control+k');
  ok(await page.locator('[data-buscar-entrada]').isVisible(), `${ancho}px: Ctrl K abre el buscador`);
  await page.keyboard.press('Escape');
  await page.fill('[name=name]', 'Prueba de ejemplo');
  await page.fill('[name=phone]', '+591 70000000');
  await page.selectOption('[name=zone_id]', { index: 1 });
  await page.fill('[name=address]', 'Calle de ejemplo 123');
  await Promise.all([page.waitForURL('**/pedido/**'), page.click('button:has-text("Confirmar pedido")')]);
  ok((await page.locator('text=Combo Resorte').count()) > 0, `${ancho}px: el pedido guarda el descuento`);

  ok(errores.length === 0, `${ancho}px: sin errores de consola (${errores.slice(0, 2).join(' | ')})`);

  if (!mov) {
    await entrar(page, 'ADMIN');
    for (const m of ['pedidos', 'pagos', 'clientes', 'productos', 'categorias', 'marcas', 'zonas', 'resenas', 'mensajes', 'usuarios']) {
      const r = await page.goto(`${BASE}/panel/m/${m}`, { waitUntil: 'networkidle' });
      ok(r.status() === 200, `panel/${m} responde 200`);
    }
    await page.goto(BASE + '/panel/m/productos', { waitUntil: 'networkidle' });
    await page.locator('[data-ver]').first().click();
    await page.waitForSelector('#modales [role=dialog]'); ok(true, 'modal Ver abre');
    await page.keyboard.press('Escape');
    await page.waitForSelector('#modales [role=dialog]', { state: 'detached' });
    await page.locator('[data-borrar]').first().click();
    await page.waitForSelector('#modales [role=dialog]');
    ok(await page.locator('#modales [role=dialog] >> text=Cancelar').isVisible(), 'confirmación propia de borrado (sin confirm())');
    await page.keyboard.press('Escape');
    await page.keyboard.press('Control+k');
    ok(await page.locator('#paleta-q').isVisible(), 'Ctrl K abre el buscador');
  }
  await b.close();
}
console.log(fallos ? `\n${fallos} verificación(es) fallaron` : '\nTodo en orden');
process.exit(fallos ? 1 : 0);
