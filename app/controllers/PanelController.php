<?php

class PanelController extends Controller
{
    /** Carga el módulo y exige permiso; si no, responde 404/403. */
    private function cargar($slug)
    {
        $m = Panel::modulo($slug);
        if (!$m) {
            http_response_code(404);
            exit($this->panelPage('panel/error', ['title' => 'No encontrado', 'mensaje' => 'Ese módulo no existe.', 'modulo' => null]));
        }
        if (!Auth::puede($slug)) {
            http_response_code(403);
            exit($this->panelPage('panel/error', ['title' => 'Sin permiso', 'mensaje' => 'Tu rol no tiene acceso a este módulo.', 'modulo' => null]));
        }
        return $m;
    }

    private function panelPage($vista, array $datos)
    {
        $datos += ['menu' => Panel::menu(Auth::rol()), 'rol' => Auth::rol(), 'yo' => Auth::usuario(), 'actual' => null];
        return $this->renderWithLayout($vista, $datos, 'panel/layout');
    }

    private function jsonProtegido()
    {
        try {
            $this->validateCsrf();
        } catch (Exception $e) {
            return $this->json(['ok' => false, 'errores' => ['_general' => 'Tu sesión caducó. Recarga la página.']], 419);
        }
    }

    public function dashboard()
    {
        $r = new ResumenService();
        return $this->panelPage('panel/dashboard', [
            'title' => 'Resumen | Panel TiendaFlex', 'actual' => 'dashboard', 'cifras' => $r->cifras(), 'ventas' => $r->ventasDiarias(),
            'estados' => $r->porEstado(), 'pedidos' => $r->ultimosPedidos(), 'bajos' => $r->stockBajo(), 'top' => $r->masVendidos(),
        ]);
    }

    public function index($slug)
    {
        $m = $this->cargar($slug);
        $q = array_map(fn($v) => is_string($v) ? mb_substr($v, 0, 80) : '', $this->request->getQuery());
        $filtros = [];
        foreach ($m->filtros as $f) {
            $filtros[] = ['name' => $f['name'], 'label' => $f['label'], 'opciones' => $m->opciones($f['opciones'])];
        }
        $campos = [];
        foreach ($m->campos as $c) {
            if ($c['tipo'] === 'select') {
                $c['opciones'] = $m->opciones($c['opciones']);
            }
            $campos[] = $c;
        }
        return $this->panelPage('panel/modulo', [
            'title' => $m->etiqueta . ' | Panel TiendaFlex', 'actual' => $slug, 'm' => $m, 'q' => $q,
            'res' => $m->listar($q), 'conteos' => $m->conteos($q), 'cifras' => $m->cifras(), 'filtros' => $filtros, 'camposJs' => $campos,
        ]);
    }

    public function show($slug, $id)
    {
        $m = $this->cargar($slug);
        $f = $m->obtener($id);
        if (!$f) {
            return $this->json(['ok' => false, 'mensaje' => 'No se encontró el registro.'], 404);
        }
        $v = $m->ver;
        $celda = fn($t, $k) => Celda::render($t, $f[$k] ?? null, $f);
        $out = [
            'ok' => true, 'id' => (int)$f['id'], 'color' => $m->color, 'icono' => !empty($v['icono_dato']) ? $f[$v['icono_dato']] : $m->icono,
            'titulo' => (string)$f[$v['titulo']], 'subtitulo' => (string)($f[$v['subtitulo']] ?? ''),
            'imagen' => !empty($v['imagen']) && !empty($f[$v['imagen']]) ? View::asset($f[$v['imagen']]) : null,
            'cifras' => array_map(fn($c) => ['etiqueta' => $c[0], 'html' => $celda($c[2], $c[1])], $v['cifras'] ?? []),
            'estados' => array_map(fn($c) => $celda($c[1], $c[0]), $v['estados'] ?? []),
            'datos' => array_map(fn($d) => ['etiqueta' => $d[0], 'icono' => $d[3] ?? 'tag', 'html' => $celda($d[2], $d[1])], $v['datos'] ?? []),
            'secciones' => $m->detalle ? ($m->detalle)($f, Database::getInstance()) : [],
            'valores' => array_intersect_key($f, array_flip(array_column($m->campos, 'name'))),
            'puede' => $m->puede, 'etiqueta' => $m->etiqueta,
        ];
        return $this->json($out);
    }

    public function save($slug)
    {
        $m = $this->cargar($slug);
        $this->jsonProtegido();
        $d = $this->request->getJson();
        $id = !empty($d['id']) ? (int)$d['id'] : null;
        if ($id ? !$m->puede['editar'] : !$m->puede['crear']) {
            return $this->json(['ok' => false, 'errores' => ['_general' => 'Esta acción no está permitida.']], 403);
        }
        if ($id && !$m->obtener($id)) {
            return $this->json(['ok' => false, 'errores' => ['_general' => 'El registro ya no existe.']], 404);
        }
        $r = $m->guardar($d, $id);
        return $this->json($r, $r['ok'] ? 200 : 422);
    }

    public function destroy($slug, $id)
    {
        $m = $this->cargar($slug);
        $this->jsonProtegido();
        if (!$m->puede['borrar']) {
            return $this->json(['ok' => false, 'mensaje' => 'Este módulo no permite borrar.'], 403);
        }
        if (Auth::esPropia($slug, $id)) {
            return $this->json(['ok' => false, 'mensaje' => 'No puedes borrar tu propia cuenta.'], 422);
        }
        $err = $m->borrar($id);
        return $this->json(['ok' => $err === null, 'mensaje' => $err ?: 'Registro borrado.'], $err ? 422 : 200);
    }

    public function csv($slug)
    {
        $m = $this->cargar($slug);
        $filas = $m->todas($this->request->getQuery());
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="tiendaflex-' . $slug . '-' . date('Ymd') . '.csv"');
        $o = fopen('php://output', 'w');
        fwrite($o, "\xEF\xBB\xBF");
        fputcsv($o, array_column($m->columnas, 'label'), ';');
        foreach ($filas as $f) {
            fputcsv($o, array_map(fn($c) => $this->celdaCsv($c, $f), $m->columnas), ';');
        }
        fclose($o);
        exit;
    }

    private function celdaCsv($c, $f)
    {
        $v = $f[$c['key']] ?? '';
        if (strpos($c['tipo'], 'estado:') === 0) {
            $e = estados(substr($c['tipo'], 7))[(string)$v] ?? null;
            return $e ? $e[0] : $v;
        }
        $v = $c['tipo'] === 'bool' ? ($v ? 'Activo' : 'Inactivo') : $v;
        return preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v; // evita fórmulas en Excel
    }

    /** Buscador Ctrl K: módulos y registros. */
    public function search()
    {
        $q = mb_substr(trim((string)$this->getQuery('q', '')), 0, 60);
        $mods = array_values(array_filter(Panel::todos(Auth::rol()), fn($m) => $q === '' || mb_stripos($m['etiqueta'], $q) !== false));
        $out = ['modulos' => array_map(fn($m) => $m + ['url' => View::url('panel/m/' . $m['slug'])], $mods), 'registros' => []];
        if (mb_strlen($q) >= 2) {
            foreach (['productos', 'pedidos', 'clientes'] as $slug) {
                if (!Auth::puede($slug)) {
                    continue;
                }
                $m = Panel::modulo($slug);
                foreach (array_slice($m->listar(['q' => $q, 'por' => 10])['filas'], 0, 4) as $f) {
                    $out['registros'][] = ['modulo' => $m->etiqueta, 'icono' => $m->icono, 'titulo' => $f['name'] ?? $f['order_number'],
                        'url' => View::url('panel/m/' . $slug . '?q=' . urlencode($q))];
                }
            }
        }
        return $this->json($out);
    }
}
