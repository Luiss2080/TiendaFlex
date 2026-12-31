<?php
/* Datos de la navegación pública: la usan la barra de escritorio, el cajón del celular y el pie.
   Cada grupo: id, etiqueta, icono, ítems [ruta, título, descripción corta, icono]. El grupo «tienda» se arma con las categorías. */
$nav_grupos = [
    'entrega' => ['Entrega', 'truck', [
        ['/#flex-hora', 'Flex Hora', 'Elige tu zona y mira a qué hora te llega', 'clock'],
        ['/seguimiento', 'Seguir mi pedido', 'Con tu número de pedido y tu teléfono', 'route'],
        ['/#flex-hora', 'Costo por anillo', 'Cuánto cuesta el envío en cada zona', 'navigation'],
    ]],
    'ayuda' => ['Ayuda', 'life-buoy', [
        ['/#preguntas', 'Preguntas frecuentes', 'Envíos, pagos simulados y cambios', 'circle-help'],
        ['/contacto', 'Escríbenos', 'Formulario y WhatsApp del equipo', 'messages-square'],
        ['/legal/terminos', 'Cambios y términos', 'Reglas de compra y devoluciones', 'scale'],
    ]],
    'nosotros' => ['Nosotros', 'users', [
        ['/nosotros', 'Quiénes somos', 'La tienda que se dobla a tu medida', 'handshake'],
        ['/legal/privacidad', 'Privacidad', 'Cómo cuidamos tus datos', 'shield-check'],
        ['/legal/cookies', 'Cookies', 'Qué guardamos en tu navegador', 'cookie'],
    ]],
];
$nav_whatsapp = whatsapp_url('Hola TiendaFlex');
