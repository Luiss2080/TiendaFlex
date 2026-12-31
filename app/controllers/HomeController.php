<?php

class HomeController extends Controller
{
    public function index()
    {
        $productos = new Product();
        return $this->page('home/index', [
            'title' => 'TiendaFlex | Compra hoy, recibe hoy en Santa Cruz de la Sierra',
            'meta_description' => 'Tienda en línea de Santa Cruz de la Sierra con entrega flex por anillos. Moda, calzado, hogar y tecnología.',
            'categorias' => (new Category())->activeWithCount(),
            'destacados' => $productos->featured(8),
            'ofertas' => $productos->offers(4),
            'zonas' => (new ShippingZone())->active(),
            'resenas' => (new Review())->latestApproved(3),
            'entregados' => (new Order())->entregados(),
            'rango' => $productos->priceRange(),
        ]);
    }
}
