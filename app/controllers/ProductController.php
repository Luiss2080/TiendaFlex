<?php

class ProductController extends Controller
{
    private $productos;

    public function __construct()
    {
        parent::__construct();
        $this->productos = new Product();
    }

    public function index()
    {
        return $this->listado($this->request->getQuery(), null);
    }

    public function category($slug)
    {
        $cat = (new Category())->bySlug($slug);
        if (!$cat) {
            return $this->notFound();
        }
        $filtros = $this->request->getQuery();
        $filtros['category'] = $slug;
        return $this->listado($filtros, $cat);
    }

    private function listado(array $f, $categoria)
    {
        $f = $this->limpiarFiltros($f);
        $r = $this->productos->filter($f, (int)($f['pagina'] ?? 1), 9);
        return $this->page('shop/index', [
            'title' => ($categoria ? $categoria['name'] . ' | ' : '') . 'Tienda | TiendaFlex',
            'resultado' => $r, 'filtros' => $f, 'categoria' => $categoria,
            'categorias' => (new Category())->activeWithCount(), 'rango' => $this->productos->priceRange(),
        ]);
    }

    private function limpiarFiltros(array $f)
    {
        $out = [];
        $out['q'] = mb_substr(trim((string)($f['q'] ?? '')), 0, 60);
        $out['category'] = preg_replace('/[^a-z0-9\-]/', '', (string)($f['category'] ?? ''));
        $out['orden'] = in_array($f['orden'] ?? '', ['precio_asc', 'precio_desc', 'nombre', 'novedad'], true) ? $f['orden'] : '';
        foreach (['min', 'max'] as $k) {
            $out[$k] = isset($f[$k]) && is_numeric($f[$k]) ? max(0, (float)$f[$k]) : '';
        }
        $out['stock'] = !empty($f['stock']) ? 1 : 0;
        $out['oferta'] = !empty($f['oferta']) ? 1 : 0;
        $out['pagina'] = max(1, (int)($f['pagina'] ?? 1));
        return $out;
    }

    public function show($slug)
    {
        $p = $this->productos->bySlug($slug);
        if (!$p) {
            return $this->notFound();
        }
        return $this->page('shop/producto', [
            'title' => $p['name'] . ' | TiendaFlex', 'meta_description' => $p['short_description'],
            'p' => $p, 'relacionados' => $this->productos->related($p, 4),
            'resenas' => (new Review())->approvedFor($p['id']), 'zonas' => (new ShippingZone())->active(),
        ]);
    }

    public function review($slug)
    {
        $this->validateCsrf();
        $p = $this->productos->bySlug($slug);
        if (!$p) {
            return $this->notFound();
        }
        $autor = mb_substr(trim((string)$this->getPost('author')), 0, 100);
        $nota = (int)$this->getPost('rating');
        $texto = mb_substr(trim((string)$this->getPost('comment')), 0, 600);
        if ($autor === '' || $nota < 1 || $nota > 5 || mb_strlen($texto) < 5) {
            $this->flashRedirect(View::url('producto/' . $slug . '#resenas'), 'error', 'Completa tu nombre, la nota y un comentario de al menos 5 letras.');
        }
        (new Review())->create(['product_id' => $p['id'], 'author' => $autor, 'rating' => $nota,
            'title' => null, 'comment' => $texto, 'approved' => 0]);
        $this->flashRedirect(View::url('producto/' . $slug . '#resenas'), 'success', '¡Gracias! Tu reseña se publicará cuando el equipo la revise.');
    }
}
