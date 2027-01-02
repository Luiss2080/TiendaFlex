# TiendaFlex

Tienda en línea **de ejemplo** de Santa Cruz de la Sierra (Bolivia): web pública, carrito, compra con pago **simulado**, seguimiento y un panel de gestión por roles. PHP 8.1+ con un MVC propio, MySQL y Tailwind CSS v4.

**Idea propia: Flex Hora.** Eliges tu zona (anillo) y tu presupuesto y la tienda promete una ventana de entrega calculada con la hora actual, el anillo y el horario de atención (lunes a sábado, 9:00 a 19:00), con el costo de envío y los productos que caben en tu presupuesto.

**Beneficios del carrito:** «Combo Resorte» (5 % comprando de 3 categorías, 10 % de 4) y envío gratis desde Bs 500 ya con el descuento; ambos se calculan en el servidor y se ven en un medidor.

**Identidad:** etiqueta colgante con cordel y resorte «flex»; colores violeta, naranja y turquesa; tipografías Sora y DM Sans; mascota **Flexi** con chat (respuestas con datos reales de la base) y botón de WhatsApp.

> Todos los datos (personas, CI, teléfonos +591 7000…, pedidos, pagos) son ficticios y están marcados «de ejemplo». Ningún pago cobra dinero real.

## Capturas

| Portada | Carrito con beneficios |
| --- | --- |
| ![Portada](docs/capturas/inicio.jpg) | ![Carrito](docs/capturas/carrito.jpg) |

| Resumen del panel | Módulo de pedidos |
| --- | --- |
| ![Resumen](docs/capturas/panel-resumen.jpg) | ![Pedidos](docs/capturas/panel-pedidos.jpg) |

![Acceso del personal](docs/capturas/login.jpg)

## Puesta en marcha

```bash
cp .env.example .env            # completa las claves; el .env nunca se sube
npm install && npm run css      # compila Tailwind en public/css/app.css
php bin/migrar.php              # crea la base y las tablas
php bin/sembrar.php             # datos de ejemplo (idempotente)
php -S 127.0.0.1:8431 router.php
```

Abre http://127.0.0.1:8431. El sembrador solo acepta las bases `tiendaflex` y `tiendaflex_test`.

## Panel (`/panel`)

Roles: **admin** (todo), **ventas** (pedidos, pagos, clientes, reseñas, mensajes) y **almacén** (productos, categorías, marcas, zonas). Menú plegable con contadores, buscador `Ctrl K`, y en cada módulo: cifras, filtros, pestañas con conteo, tabla centrada, Ver/Editar/Borrar (modales a dos columnas, confirmación propia) y CSV. El «Acceso rápido por rol» del login solo existe con `APP_ENV=local` y sale de las variables `ACCESO_*` del `.env`.

## Pruebas y calidad

```bash
php tests/run.php          # usa tiendaflex_test (se crea y siembra sola)
npm run css                # compilación
TF_URL=http://127.0.0.1:8431 npm run e2e   # recorrido con Playwright (servidor en marcha)
```

## Créditos

Iconos [Lucide](https://lucide.dev) e iconos de marcas de [Simple Icons](https://simpleicons.org). Ilustraciones de producto propias (SVG).
