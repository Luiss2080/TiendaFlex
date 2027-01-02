<?php

/**
 * Carrito en sesión. Solo guarda {id de producto => cantidad}; el precio, el
 * nombre y el stock se resuelven SIEMPRE en el servidor desde la base.
 */
class CartService
{
    const SESSION_KEY = 'carrito';
    const MAX_POR_ARTICULO = 20;

    private $productos;

    public function __construct($productos = null)
    {
        $this->productos = $productos ?: new Product();
    }

    public function raw()
    {
        $c = Session::get(self::SESSION_KEY, []);
        return is_array($c) ? $c : [];
    }

    public function add($id, $cantidad = 1)
    {
        $p = $this->productos->byId($id);
        if (!$p || (int)$p['stock'] < 1) {
            return false;
        }
        $c = $this->raw();
        $c[(int)$id] = $this->limitar(($c[(int)$id] ?? 0) + (int)$cantidad, $p);
        Session::set(self::SESSION_KEY, $c);
        return true;
    }

    public function set($id, $cantidad)
    {
        $c = $this->raw();
        if ((int)$cantidad <= 0) {
            unset($c[(int)$id]);
        } elseif (isset($c[(int)$id]) && ($p = $this->productos->byId($id))) {
            $c[(int)$id] = $this->limitar((int)$cantidad, $p);
        }
        Session::set(self::SESSION_KEY, $c);
    }

    public function remove($id)
    {
        $this->set($id, 0);
    }

    public function count()
    {
        return array_sum(array_map("intval", $this->raw()));
    }

    public function clear()
    {
        Session::remove(self::SESSION_KEY);
    }

    /** Líneas con precio del servidor y totales. */
    public function resumen($envio = 0)
    {
        $raw = $this->raw();
        $lineas = [];
        $subtotal = 0;
        $unidades = 0;
        foreach ($this->productos->byIds(array_keys($raw)) as $p) {
            $q = $this->limitar($raw[$p['id']], $p);
            if ($q < 1) {
                continue;
            }
            $total = $p['final_price'] * $q;
            $lineas[] = ['product' => $p, 'quantity' => $q, 'total' => $total];
            $subtotal += $total;
            $unidades += $q;
        }
        $b = BeneficiosService::calcular($lineas, $envio);
        return ['lineas' => $lineas, 'subtotal' => $subtotal, 'unidades' => $unidades,
            'descuento' => $b['descuento'], 'envio' => $b['envio'], 'total' => $b['total'], 'beneficios' => $b];
    }

    private function limitar($cantidad, $producto)
    {
        return max(0, min((int)$cantidad, self::MAX_POR_ARTICULO, (int)$producto['stock']));
    }
}
