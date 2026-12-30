<?php

class TrackingController extends Controller
{
    public function form()
    {
        return $this->page('tracking/index', ['title' => 'Seguir mi pedido | TiendaFlex', 'pedido' => null, 'buscado' => false,
            'numero' => (string)$this->getQuery('numero', '')]);
    }

    public function search()
    {
        $this->csrfOrBack();
        $numero = mb_substr(trim((string)$this->getPost('numero')), 0, 30);
        $pedido = (new Order())->track($numero, $this->getPost('telefono'));
        return $this->page('tracking/index', ['title' => 'Seguir mi pedido | TiendaFlex', 'pedido' => $pedido, 'buscado' => true, 'numero' => $numero]);
    }
}
