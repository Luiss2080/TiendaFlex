<?php

// [método, ruta, 'Controlador@acción', [middlewares]]
$panel = ['Panel'];

return [
    // Sitio público
    ['get', '/', 'HomeController@index'],
    ['get', '/tienda', 'ProductController@index'],
    ['get', '/tienda/categoria/{slug}', 'ProductController@category'],
    ['get', '/producto/{slug}', 'ProductController@show'],
    ['post', '/producto/{slug}/resena', 'ProductController@review'],
    ['get', '/carrito', 'CartController@index'],
    ['post', '/carrito/agregar', 'CartController@add'],
    ['post', '/carrito/actualizar', 'CartController@update'],
    ['post', '/carrito/quitar', 'CartController@remove'],
    ['get', '/checkout', 'CheckoutController@form'],
    ['post', '/checkout', 'CheckoutController@place'],
    ['get', '/pedido/{numero}', 'CheckoutController@done'],
    ['get', '/seguimiento', 'TrackingController@form'],
    ['post', '/seguimiento', 'TrackingController@search'],
    ['get', '/nosotros', 'PageController@about'],
    ['get', '/contacto', 'PageController@contact'],
    ['get', '/legal/{pagina}', 'PageController@legal'],
    ['post', '/contacto', 'PageController@sendContact'],

    // API pública
    ['get', '/api/buscar', 'ApiController@search'],
    ['get', '/api/carrito/contador', 'ApiController@cartCount'],
    ['get', '/api/flex', 'ApiController@flex'],
    ['post', '/api/chat', 'ApiController@chat'],

    // Acceso
    ['get', '/login', 'AuthController@form'],
    ['post', '/login', 'AuthController@login'],
    ['post', '/logout', 'AuthController@logout'],

    // Panel
    ['get', '/panel', 'PanelController@dashboard', $panel],
    ['get', '/panel/buscar', 'PanelController@search', $panel],
    ['get', '/panel/m/{modulo}', 'PanelController@index', $panel],
    ['get', '/panel/m/{modulo}/csv', 'PanelController@csv', $panel],
    ['get', '/panel/m/{modulo}/{id}', 'PanelController@show', $panel],
    ['post', '/panel/m/{modulo}', 'PanelController@save', $panel],
    ['post', '/panel/m/{modulo}/{id}/borrar', 'PanelController@destroy', $panel],
];
