// Dibuja las ilustraciones SVG propias de cada producto (estilo «sticker» con contorno de tinta).
// Uso: node bin/generar-ilustraciones.mjs
import { writeFileSync, mkdirSync } from 'node:fs';
import { execSync } from 'node:child_process';

const productos = JSON.parse(execSync('php bin/catalogo-json.php').toString());
const T = '#1E1B2E';
const mezclar = (hex, a, t) => { // a: color destino en hex
  const p = (h) => [1, 3, 5].map(i => parseInt(h.slice(i, i + 2), 16));
  const x = p(hex), y = p(a);
  return '#' + x.map((v, i) => Math.round(v + (y[i] - v) * t).toString(16).padStart(2, '0')).join('');
};
const claro = (c, t = .35) => mezclar(c, '#ffffff', t);
const oscuro = (c, t = .3) => mezclar(c, '#000000', t);
const ow = (w) => `stroke="${T}" stroke-width="${w}" stroke-linejoin="round" stroke-linecap="round"`;
const o = `stroke="${T}" stroke-width="7" stroke-linejoin="round" stroke-linecap="round"`;

const formas = {
  polera: c => `<path d="M250 190l110-38c14 36 66 36 80 0l110 38 70 110-72 40-30-34v290H282V306l-30 34-72-40z" fill="${c}" ${o}/><path d="M360 152c14 36 66 36 80 0" fill="none" ${o}/><path d="M300 400h200" stroke="${claro(c)}" stroke-width="10" stroke-linecap="round"/>`,
  camisa: c => `<path d="M250 190l100-34 50 52 50-52 100 34 66 120-66 30-20-30v300H270V310l-20 30-66-30z" fill="${c}" ${o}/><path d="M400 208v382M350 156l50 52-50 40-34-62zM450 156l-50 52 50 40 34-62z" fill="${claro(c)}" ${o}/>${[270, 330, 390, 450, 510].map(y => `<circle cx="400" cy="${y + 20}" r="7" fill="${T}"/>`).join('')}`,
  chaqueta: c => `<path d="M240 190l110-40 50 40 50-40 110 40 70 280-64 18-14-90v230H252V398l-14 90-64-18z" fill="${c}" ${o}/><path d="M400 190v420" ${o} fill="none"/><path d="M350 150l50 40M450 150l-50 40" ${o} fill="none"/><rect x="290" y="440" width="90" height="26" rx="13" fill="${claro(c, .5)}" ${o}/><rect x="420" y="440" width="90" height="26" rx="13" fill="${claro(c, .5)}" ${o}/>`,
  jean: c => `<path d="M270 140h260l40 480H430l-30-330-30 330H230z" fill="${c}" ${o}/><path d="M270 140h260v50H270z" fill="${oscuro(c, .2)}" ${o}/><path d="M400 190v100" ${o} fill="none"/><path d="M300 220l50 40" stroke="${claro(c, .5)}" stroke-width="7" stroke-linecap="round"/>`,
  buzo: c => `<path d="M240 200l100-44c14 30 106 30 120 0l100 44 80 270-70 20-18-90v220H248V400l-18 90-70-20z" fill="${c}" ${o}/><path d="M340 156c14 40 106 40 120 0" fill="${oscuro(c, .25)}" ${o}/><path d="M360 230v110M440 230v110" ${o} fill="none"/><rect x="300" y="480" width="200" height="84" rx="16" fill="${claro(c, .25)}" ${o}/>`,
  zapatilla: c => `<path d="M120 480c-6-110 30-150 110-170l40 50c50 36 130-10 170 40 70 14 150 36 170 88l8 52H120z" fill="${c}" ${o}/><path d="M110 560h600v36c0 24-16 34-40 34H150c-24 0-40-12-40-34z" fill="#fff" ${o}/><path d="M290 380l40 24M330 350l40 24M370 330l40 24" ${o} fill="none"/><path d="M180 470c60 30 150 30 230-10" stroke="${claro(c, .55)}" stroke-width="12" fill="none" stroke-linecap="round"/>`,
  sandalia: c => `<path d="M130 520c0-40 60-70 220-70 150 0 300 24 310 90 0 40-60 56-250 56-190 0-280-20-280-76z" fill="${claro(c, .5)}" ${o}/><path d="M270 468c10-90 50-130 90-130s70 40 60 110M400 450c20-80 60-110 110-96l30 30" fill="none" stroke="${c}" stroke-width="40" stroke-linecap="round"/><path d="M270 468c10-90 50-130 90-130s70 40 60 110" fill="none" ${o} opacity=".35"/>`,
  botin: c => `<path d="M270 130h190v250c0 30 24 40 60 50l130 40c40 14 60 30 60 70v50H210V130z" fill="${c}" ${o}/><path d="M200 570h500v60c0 24-12 34-40 34H240c-28 0-40-10-40-34z" fill="${oscuro(c, .45)}" ${o}/><path d="M270 200h190M270 260h190M270 320h190" ${o} fill="none"/><circle cx="262" cy="200" r="9" fill="${T}"/>`,
  reloj: c => `<rect x="320" y="90" width="160" height="150" fill="${oscuro(c, .3)}" ${o}/><rect x="320" y="560" width="160" height="150" fill="${oscuro(c, .3)}" ${o}/><circle cx="400" cy="400" r="190" fill="${c}" ${o}/><circle cx="400" cy="400" r="150" fill="#fff" ${o}/><path d="M400 400V290M400 400l70 40" ${o} fill="none"/><circle cx="400" cy="400" r="12" fill="${T}"/>${[0, 90, 180, 270].map(a => `<path d="M400 270v-14" transform="rotate(${a} 400 400)" ${o} fill="none"/>`).join('')}`,
  mochila: c => `<path d="M300 150c0-60 200-60 200 0" fill="none" ${ow(14)}/><path d="M230 220c0-60 340-60 340 0v400c0 40-30 56-70 56H300c-40 0-70-16-70-56z" fill="${c}" ${o}/><rect x="290" y="420" width="220" height="170" rx="26" fill="${claro(c, .3)}" ${o}/><path d="M290 300h220" ${o} fill="none"/><rect x="370" y="440" width="60" height="22" rx="11" fill="${T}"/>`,
  billetera: c => `<rect x="170" y="240" width="460" height="330" rx="40" fill="${c}" ${o}/><path d="M170 320h460" ${o} fill="none"/><rect x="470" y="380" width="190" height="110" rx="30" fill="${claro(c, .3)}" ${o}/><circle cx="520" cy="435" r="16" fill="${T}"/><path d="M210 290h120" stroke="${claro(c, .6)}" stroke-width="8" stroke-linecap="round"/>`,
  gafas: c => `<path d="M120 360h560" ${o} fill="none"/><rect x="130" y="320" width="250" height="180" rx="70" fill="${oscuro(c, .45)}" ${o}/><rect x="420" y="320" width="250" height="180" rx="70" fill="${oscuro(c, .45)}" ${o}/><path d="M380 370c14-20 26-20 40 0" fill="none" ${o}/><path d="M120 360l-30-40M680 360l30-40" ${o} fill="none"/><path d="M170 360l60 40M460 360l60 40" stroke="${claro(c, .6)}" stroke-width="12" stroke-linecap="round"/>`,
  gorra: c => `<path d="M170 480c0-190 100-290 230-290s230 100 230 290z" fill="${c}" ${o}/><path d="M630 480c80 4 140 24 150 52-20 22-120 24-210 4z" fill="${oscuro(c, .3)}" ${o}/><path d="M400 190v290M290 240c-30 60-40 140-30 240M510 240c30 60 40 140 30 240" ${o} fill="none"/><circle cx="400" cy="184" r="16" fill="${claro(c, .5)}" ${o}/>`,
  termo: c => `<rect x="330" y="110" width="140" height="70" rx="22" fill="${oscuro(c, .35)}" ${o}/><path d="M320 180h160v440c0 40-30 60-80 60s-80-20-80-60z" fill="${c}" ${o}/><path d="M320 300h160M320 520h160" ${o} fill="none"/><path d="M360 220v380" stroke="${claro(c, .6)}" stroke-width="12" stroke-linecap="round"/>`,
  tazas: c => ['0', '1', '2'].map((_, i) => `<g transform="translate(${130 + i * 190} ${300 + (i === 1 ? -50 : 20)})"><path d="M0 0h170v150c0 50-40 76-85 76S0 200 0 150z" fill="${[c, claro(c, .45), oscuro(c, .15)][i]}" ${o}/><path d="M170 36c60 0 60 90 0 90" fill="none" ${ow(14)}/><ellipse cx="85" cy="0" rx="85" ry="16" fill="${oscuro(c, .4)}" ${o}/></g>`).join(''),
  lampara: c => `<path d="M290 250l60-120h100l60 120z" fill="${c}" ${o}/><path d="M400 250l-70 180 70 110" fill="none" ${ow(14)}/><ellipse cx="400" cy="640" rx="140" ry="36" fill="${oscuro(c, .3)}" ${o}/><path d="M400 540v100" ${ow(14)} fill="none"/><path d="M340 280l-40 70M400 290v90M460 280l40 70" stroke="#FACC15" stroke-width="10" stroke-linecap="round"/>`,
  sartenes: c => [[90, 360, 330], [250, 300, 270], [380, 340, 220]].map(([x, y, r], i) => `<g transform="translate(${x} ${y + 40 * i})"><circle cx="${r / 2 + 40}" cy="${r / 4 + 40}" r="${r / 2}" fill="${i === 1 ? claro(c, .3) : c}" ${o}/><circle cx="${r / 2 + 40}" cy="${r / 4 + 40}" r="${r / 2 - 36}" fill="#2a2640" ${o}/><rect x="${r + 40}" y="${r / 4 + 22}" width="${150 - i * 20}" height="34" rx="17" fill="${T}"/></g>`).join('').replace(/<g transform="translate\(250 340\)"/, '<g transform="translate(250 340)"'),
  manta: c => `<path d="M140 220c140-40 380 40 520 0v380c-140 40-380-40-520 0z" fill="${c}" ${o}/>${[0, 1, 2, 3, 4].map(i => `<path d="M${140 + i * 104} ${230 + (i % 2) * 6}v380" stroke="${claro(c, .5)}" stroke-width="10" opacity=".7"/>`).join('')}<path d="M140 320c140-40 380 40 520 0M140 450c140-40 380 40 520 0" fill="none" stroke="${oscuro(c, .25)}" stroke-width="8"/>`,
  audifonos: c => `<path d="M190 460V380c0-140 80-220 210-220s210 80 210 220v80" fill="none" ${ow(26)}/><rect x="150" y="400" width="130" height="220" rx="56" fill="${c}" ${o}/><rect x="520" y="400" width="130" height="220" rx="56" fill="${c}" ${o}/><rect x="180" y="450" width="70" height="120" rx="30" fill="${claro(c, .5)}" ${o}/><rect x="550" y="450" width="70" height="120" rx="30" fill="${claro(c, .5)}" ${o}/>`,
  parlante: c => `<rect x="190" y="200" width="420" height="440" rx="130" fill="${c}" ${o}/><circle cx="400" cy="400" r="120" fill="${oscuro(c, .45)}" ${o}/><circle cx="400" cy="400" r="46" fill="${claro(c, .4)}" ${o}/><circle cx="400" cy="258" r="20" fill="${claro(c, .5)}" ${o}/><path d="M290 590h220" ${o} fill="none"/>`,
  cargador: c => `<rect x="280" y="230" width="240" height="330" rx="44" fill="${c}" ${o}/><rect x="340" y="140" width="40" height="90" rx="8" fill="#fff" ${o}/><rect x="420" y="140" width="40" height="90" rx="8" fill="#fff" ${o}/><rect x="350" y="470" width="100" height="44" rx="22" fill="${T}"/><path d="M420 300l-50 80h60l-50 80" fill="none" stroke="#FACC15" stroke-width="14" stroke-linecap="round" stroke-linejoin="round"/>`,
  soporte: c => `<path d="M170 560h460l40 60H130z" fill="${c}" ${o}/><path d="M230 560l130-300h80l130 300" fill="none" ${ow(26)}/><path d="M200 260h400l-20 80H220z" fill="${claro(c, .3)}" ${o}/><path d="M300 330h200" stroke="${T}" stroke-width="6" opacity=".4"/>`,
};

mkdirSync('public/img/productos', { recursive: true });
for (const [slug, forma, color] of productos) {
  const f = (formas[forma] || formas.polera)(color);
  const fondo = claro(color, .86);
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" role="img" aria-label="${slug.replace(/-/g, ' ')}">
<defs><radialGradient id="g" cx="50%" cy="38%" r="70%"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="${fondo}"/></radialGradient></defs>
<rect width="800" height="800" fill="url(#g)"/>
<g fill="none" stroke="${color}" stroke-opacity=".16" stroke-width="3"><circle cx="400" cy="400" r="260"/><circle cx="400" cy="400" r="330"/><circle cx="400" cy="400" r="400"/></g>
<ellipse cx="400" cy="708" rx="230" ry="22" fill="${T}" opacity=".12"/>
<g>${f}</g>
</svg>`;
  writeFileSync(`public/img/productos/${slug}.svg`, svg);
}
console.log(productos.length, 'ilustraciones de producto');
