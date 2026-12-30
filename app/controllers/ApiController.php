<?php

class ApiController extends Controller
{
    public function search()
    {
        $q = mb_substr(trim((string)$this->getQuery('q', '')), 0, 60);
        if (mb_strlen($q) < 2) {
            return $this->json(['resultados' => []]);
        }
        $r = (new Product())->filter(['q' => $q], 1, 6)['data'];
        return $this->json(['resultados' => array_map(function ($p) {
            return ['nombre' => $p['name'], 'categoria' => $p['category_name'], 'precio' => dinero_txt($p['final_price']),
                'imagen' => View::asset($p['image']), 'url' => View::url('producto/' . $p['slug'])];
        }, $r)]);
    }

    public function cartCount()
    {
        return $this->json(['cantidad' => (new CartService())->count()]);
    }

    /** Flex Hora: ventana de entrega por zona y sugerencias por presupuesto. */
    public function flex()
    {
        $zona = (new ShippingZone())->activeById((int)$this->getQuery('zona'));
        if (!$zona) {
            return $this->json(['ok' => false, 'mensaje' => 'Elige tu zona.'], 422);
        }
        $v = FlexService::ventana(new DateTimeImmutable('now'), $zona['eta_minutes']);
        $presupuesto = max(0, (float)$this->getQuery('presupuesto', 0));
        $sug = $presupuesto > 0 ? (new Product())->withinBudget(max(0, $presupuesto - $zona['price']), 3) : [];
        return $this->json(['ok' => true, 'zona' => $zona['name'], 'anillo' => (int)$zona['ring'], 'envio' => dinero_txt($zona['price']),
            'eta' => (int)$zona['eta_minutes'], 'ventana' => $v['etiqueta'], 'hoy' => $v['hoy'],
            'sugerencias' => array_map(function ($p) {
                return ['nombre' => $p['name'], 'precio' => dinero_txt($p['final_price']), 'imagen' => View::asset($p['image']),
                    'url' => View::url('producto/' . $p['slug'])];
            }, $sug)]);
    }

    public function chat()
    {
        try {
            $this->validateCsrf();
        } catch (Exception $e) {
            return $this->json(['texto' => 'Recarga la página para seguir conversando.', 'opciones' => [], 'productos' => [], 'enlace' => null], 419);
        }
        return $this->json((new ChatService())->responder((string)$this->getInput('mensaje', '')));
    }
}
