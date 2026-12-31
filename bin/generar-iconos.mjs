// Extrae los iconos usados (Lucide + marcas de Simple Icons) a resources/iconos.php
import { readFileSync, writeFileSync } from 'node:fs';
const lucide = ['circle-help','scale','cookie','handshake','ruler','messages-square','compass','shopping-bag','shopping-cart','search','menu','x','user','user-round','users','package','package-check','truck','map-pin','clock','phone','mail','message-circle','send','star','heart','tag','tags','percent','credit-card','qr-code','banknote','wallet','shield-check','rotate-ccw','chevron-down','chevron-right','chevron-left','chevron-up','arrow-right','arrow-left','plus','minus','trash-2','pencil','eye','check','check-circle','circle-alert','info','layout-dashboard','box','boxes','folder-tree','receipt','message-square','inbox','settings','log-out','log-in','bell','calendar','calendar-days','printer','download','filter','sliders-horizontal','bar-chart-3','trending-up','trending-down','shirt','footprints','watch','home','cooking-pot','smartphone','headphones','zap','sparkles','gift','store','navigation','route','lock','key-round','badge-check','hourglass','flame','refresh-cw','copy','external-link','more-horizontal','building-2','id-card','panel-left','panel-left-close','moon','sun','alert-triangle','circle-dollar-sign','list-checks','history','undo-2','file-text','mouse-pointer-click','laptop','backpack','lamp','coffee','glasses','hash','at-sign','image','shield','arrow-up','life-buoy','link','eye-off'];
const marcas = ['facebook','instagram','tiktok','whatsapp','youtube','x'];
const salida = {};
for (const n of lucide) {
  let s;
  try { s = readFileSync(`node_modules/lucide-static/icons/${n}.svg`, 'utf8'); }
  catch { console.error('Falta icono', n); continue; }
  salida[n] = { t: 'l', d: s.replace(/^[\s\S]*?>\s*(?=<(path|circle|rect|line|polyline|polygon|ellipse))/, '').replace(/<\/svg>\s*$/, '').replace(/\s+/g, ' ').trim() };
}
for (const n of marcas) {
  const s = readFileSync(`node_modules/simple-icons/icons/${n}.svg`, 'utf8');
  const d = s.match(/<path d="([^"]+)"/)[1];
  salida[n === 'x' ? 'red-x' : n] = { t: 'm', d: `<path d="${d}"/>` };
}
let php = "<?php\n// Generado por bin/generar-iconos.mjs (Lucide, ISC; Simple Icons, CC0). No editar a mano.\nreturn [\n";
for (const [n, v] of Object.entries(salida)) php += `    '${n}' => ['${v.t}', '${v.d.replace(/'/g, "\\'")}'],\n`;
php += "];\n";
writeFileSync('resources/iconos.php', php);
console.log(Object.keys(salida).length, 'iconos');
