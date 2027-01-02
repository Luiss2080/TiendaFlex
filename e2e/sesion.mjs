// Utilidades de prueba: lee las cuentas de acceso rápido del .env (sin imprimirlas) e inicia sesión.
import { readFileSync } from 'node:fs';
import { chromium } from 'playwright';
export const BASE = process.env.TF_URL || 'http://127.0.0.1:49800';
export function env() {
  const o = {};
  for (const l of readFileSync(new URL('../.env', import.meta.url), 'utf8').split(/\r?\n/)) { const m = l.match(/^([A-Z_]+)=(.*)$/); if (m) o[m[1]] = m[2].replace(/^["']|["']$/g, ''); }
  return o;
}
export async function entrar(page, rol = 'ADMIN') {
  const e = env();
  await page.goto(BASE + '/login');
  await page.fill('#correo', process.env[`ACCESO_${rol}_EMAIL`] || e[`ACCESO_${rol}_EMAIL`]);
  await page.fill('#clave', process.env[`ACCESO_${rol}_CLAVE`] || e[`ACCESO_${rol}_CLAVE`]);
  await Promise.all([page.waitForURL('**/panel'), page.click('button:has-text("Ingresar")')]);
}
export async function abrir(ancho = 1440, alto = 900) {
  const b = await chromium.launch();
  const ctx = await b.newContext({ viewport: { width: ancho, height: alto } });
  const page = await ctx.newPage();
  const errores = [];
  page.on('console', (m) => m.type() === 'error' && errores.push(m.text()));
  page.on('pageerror', (e) => errores.push(String(e)));
  return { b, page, errores };
}
