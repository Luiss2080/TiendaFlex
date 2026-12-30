// Muestra el HTML/errores de una ruta del panel con sesión. Uso: node e2e/curl-sesion.mjs <ruta>
import { abrir, entrar, BASE } from './sesion.mjs';
const { b, page } = await abrir();
await entrar(page);
const r = await page.goto(BASE + '/panel/' + process.argv[2]);
console.log(r.status()); console.log((await page.content()).slice(0, 700));
await b.close();
