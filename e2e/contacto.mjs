// Envía el formulario de contacto y captura el aviso de éxito. Uso: node e2e/contacto.mjs <carpeta>
import { abrir, BASE } from './sesion.mjs';
import { execFileSync } from 'node:child_process';
const dir = process.argv[2];
const { b, page } = await abrir(1440, 900);
await page.goto(BASE + '/contacto', { waitUntil: 'networkidle' });
await page.fill('[name=name]', 'Prueba e2e'); await page.fill('[name=email]', 'e2e-prueba@tiendaflex.example');
await page.fill('[name=subject]', 'Consulta de ejemplo'); await page.fill('[name=message]', '[e2e] Mensaje de prueba para verificar el aviso.');
await page.click('form[action$="contacto"] button'); await page.waitForLoadState('networkidle'); await page.waitForTimeout(800);
console.log('aviso visible:', await page.locator('[role=status], .aviso, [data-aviso]').count());
await page.screenshot({ path: `${dir}/q-contacto-aviso.png` });
await b.close();
console.log(execFileSync('php', ['bin/limpiar-pruebas.php'], { encoding: 'utf8' }).trim());
