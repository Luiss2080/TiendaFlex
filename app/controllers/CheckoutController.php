<?php

class CheckoutController extends Controller
{
    public function form()
    {
        $carrito = new CartService();
        $zonas = new ShippingZone();
        $zona = $zonas->activeById(Session::get('zona_id'));
        $resumen = $carrito->resumen($zona ? $zona['price'] : 0);
        if (!$resumen['lineas']) {
            $this->flashRedirect(View::url('carrito'), 'error', 'Tu carrito está vacío.');
        }
        return $this->page('checkout/form', [
            'title' => 'Finalizar compra | TiendaFlex', 'resumen' => $resumen,
            'zonas' => $zonas->active(), 'zona' => $zona, 'errores' => Session::flash('errores') ?: [],
            'viejo' => Session::flash('viejo') ?: [],
        ]);
    }

    public function place()
    {
        $this->csrfOrBack();
        $datos = [
            'name' => mb_substr(trim((string)$this->getPost('name')), 0, 160),
            'phone' => preg_replace('/[^\d+ ]/', '', (string)$this->getPost('phone')),
            'email' => mb_substr(trim((string)$this->getPost('email')), 0, 180),
            'address' => mb_substr(trim((string)$this->getPost('address')), 0, 255),
            'notes' => mb_substr(trim((string)$this->getPost('notes')), 0, 255),
        ];
        $metodo = (string)$this->getPost('payment_method');
        $zona = (new ShippingZone())->activeById((int)$this->getPost('zone_id'));
        $errores = $this->validar($datos, $metodo, $zona);

        if ($errores) {
            Session::flash('errores', $errores);
            Session::flash('viejo', $datos + ['zone_id' => (int)$this->getPost('zone_id'), 'payment_method' => $metodo]);
            $this->redirect(View::url('checkout'));
        }
        Session::set('zona_id', (int)$zona['id']);
        $carrito = new CartService();
        $resumen = $carrito->resumen($zona['price']);
        try {
            $numero = (new Order())->place($resumen['lineas'], $datos, $zona, $metodo);
        } catch (Throwable $e) {
            $this->flashRedirect(View::url('carrito'), 'error', $e instanceof RuntimeException ? $e->getMessage() : 'No pudimos crear tu pedido. Inténtalo de nuevo.');
        }
        $carrito->clear();
        $this->redirect(View::url('pedido/' . $numero));
    }

    private function validar(array $d, $metodo, $zona)
    {
        $e = [];
        if (mb_strlen($d['name']) < 3) {
            $e['name'] = 'Escribe tu nombre completo.';
        }
        if (strlen(preg_replace('/\D/', '', $d['phone'])) < 8) {
            $e['phone'] = 'Escribe un teléfono de contacto válido.';
        }
        if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $e['email'] = 'El correo no tiene un formato válido.';
        }
        if (mb_strlen($d['address']) < 6) {
            $e['address'] = 'Indica la dirección o una referencia clara.';
        }
        if (!$zona) {
            $e['zone_id'] = 'Elige la zona de entrega.';
        }
        if (!in_array($metodo, ['qr_simulado', 'tarjeta_simulada', 'contra_entrega'], true)) {
            $e['payment_method'] = 'Elige cómo quieres pagar.';
        }
        return $e;
    }

    public function done($numero)
    {
        $pedido = (new Order())->byNumber($numero);
        if (!$pedido) {
            return $this->notFound();
        }
        $v = $pedido['zone_id'] ? FlexService::ventana(new DateTimeImmutable($pedido['created_at']), $pedido['eta_minutes']) : null;
        return $this->page('checkout/listo', ['title' => 'Pedido ' . $pedido['order_number'] . ' | TiendaFlex', 'pedido' => $pedido, 'ventana' => $v]);
    }
}
