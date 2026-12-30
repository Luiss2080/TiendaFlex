<?php

class CartController extends Controller
{
    private $carrito;

    public function __construct()
    {
        parent::__construct();
        $this->carrito = new CartService();
    }

    public function index()
    {
        $zonas = new ShippingZone();
        $zona = $zonas->activeById(Session::get('zona_id'));
        $resumen = $this->carrito->resumen($zona ? $zona['price'] : 0);
        return $this->page('cart/index', [
            'title' => 'Tu carrito | TiendaFlex', 'resumen' => $resumen,
            'zonas' => $zonas->active(), 'zona' => $zona,
            'sugeridos' => (new Product())->featured(4),
        ]);
    }

    public function add()
    {
        $this->protegido();
        $ok = $this->carrito->add($this->getInput('product_id'), (int)$this->getInput('quantity', 1));
        return $this->responder($ok, $ok ? 'Agregado al carrito.' : 'Este producto no está disponible.');
    }

    public function update()
    {
        $this->protegido();
        $this->carrito->set($this->getInput('product_id'), (int)$this->getInput('quantity', 0));
        if ($zona = $this->getInput('zona_id')) {
            Session::set('zona_id', (int)$zona);
        }
        return $this->responder(true, 'Carrito actualizado.');
    }

    public function remove()
    {
        $this->protegido();
        $this->carrito->remove($this->getInput('product_id'));
        return $this->responder(true, 'Producto quitado.');
    }

    private function protegido()
    {
        if ($this->esJson()) {
            try {
                $this->validateCsrf();
            } catch (Exception $e) {
                return $this->json(['ok' => false, 'mensaje' => 'Tu sesión caducó. Recarga la página.'], 419);
            }
        } else {
            $this->csrfOrBack();
        }
    }

    private function esJson()
    {
        return $this->isAjax();
    }

    private function responder($ok, $mensaje)
    {
        if ($this->esJson()) {
            return $this->json(['ok' => $ok, 'mensaje' => $mensaje, 'cantidad' => $this->carrito->count()], $ok ? 200 : 422);
        }
        Session::flash($ok ? 'success' : 'error', $mensaje);
        $this->redirect($_SERVER['HTTP_REFERER'] ?? View::url('carrito'));
    }
}
