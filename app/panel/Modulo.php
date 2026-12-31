<?php

/** Un módulo del panel descrito por un arreglo (app/panel/modulos/*.php): lista, filtros, formulario y borrado. */
class Modulo
{
    public $c;
    private $db;

    public function __construct(array $config)
    {
        $this->c = $config + ['puede' => [], 'cifras' => [], 'filtros' => [], 'campos' => [], 'columnas' => [], 'where' => '1=1'];
        $this->c['puede'] += ['crear' => true, 'editar' => true, 'borrar' => true];
        $this->db = Database::getInstance();
    }

    public function __get($k)
    {
        return $this->c[$k] ?? null;
    }

    public function opciones($origen)
    {
        if (is_string($origen)) {
            return array_map(fn($r) => [(string)$r['id'], $r['name']], $this->db->select($origen));
        }
        return $origen;
    }

    /** Condiciones y parámetros según búsqueda, pestaña y filtros. */
    private function condiciones(array $q, $conTab = true)
    {
        $w = [$this->c['where']];
        $p = [];
        $t = trim((string)($q['q'] ?? ''));
        if ($t !== '' && !empty($this->c['buscar'])) {
            $or = [];
            foreach ($this->c['buscar'] as $i => $col) {
                $or[] = "$col LIKE :b$i";
                $p["b$i"] = "%$t%";
            }
            $w[] = '(' . implode(' OR ', $or) . ')';
        }
        if ($conTab && isset($q['tab']) && $q['tab'] !== '' && !empty($this->c['tabs'])) {
            $w[] = $this->c['tabs']['col'] . ' = :tab';
            $p['tab'] = $q['tab'];
        }
        foreach ($this->c['filtros'] as $i => $f) {
            $v = $q[$f['name']] ?? '';
            if ($v !== '') {
                $w[] = $f['col'] . " = :f$i";
                $p["f$i"] = $v;
            }
        }
        return [implode(' AND ', $w), $p];
    }

    /** Orden elegido en «Control de…»: lista blanca, nunca texto del usuario dentro del SQL. */
    public function orden(array $q)
    {
        $mapa = ['recientes' => $this->c['alias'] . '.id DESC', 'antiguos' => $this->c['alias'] . '.id ASC'];
        return $mapa[$q['orden'] ?? ''] ?? $this->c['orden'];
    }

    public function listar(array $q)
    {
        list($w, $p) = $this->condiciones($q);
        $por = in_array((int)($q['por'] ?? 10), [10, 25, 50], true) ? (int)($q['por'] ?? 10) : 10;
        $pagina = max(1, (int)($q['pagina'] ?? 1));
        $total = (int)$this->db->selectOne("SELECT COUNT(*) AS n FROM {$this->c['from']} WHERE $w", $p)['n'];
        $ultima = max(1, (int)ceil($total / $por));
        $pagina = min($pagina, $ultima);
        $filas = $this->db->select("SELECT {$this->c['select']} FROM {$this->c['from']} WHERE $w ORDER BY {$this->orden($q)} LIMIT $por OFFSET " . (($pagina - 1) * $por), $p);
        return compact('filas', 'total', 'por', 'pagina', 'ultima');
    }

    public function todas(array $q)
    {
        list($w, $p) = $this->condiciones($q);
        return $this->db->select("SELECT {$this->c['select']} FROM {$this->c['from']} WHERE $w ORDER BY {$this->orden($q)} LIMIT 5000", $p);
    }

    /** Conteo por pestaña (respeta la búsqueda y los filtros, no la pestaña). */
    public function conteos(array $q)
    {
        if (empty($this->c['tabs'])) {
            return [];
        }
        list($w, $p) = $this->condiciones($q, false);
        $col = $this->c['tabs']['col'];
        $out = ['' => 0];
        foreach ($this->db->select("SELECT $col AS k, COUNT(*) AS n FROM {$this->c['from']} WHERE $w GROUP BY $col", $p) as $r) {
            $out[(string)$r['k']] = (int)$r['n'];
            $out[''] += (int)$r['n'];
        }
        return $out;
    }

    public function total()
    {
        return (int)$this->db->selectOne("SELECT COUNT(*) AS n FROM {$this->c['from']} WHERE {$this->c['where']}")['n'];
    }

    /** Altas por día de los últimos 7 días (para el minigráfico); vacío si la tabla no tiene fecha. */
    public function serie()
    {
        $col = $this->c['fecha'] ?? ($this->c['alias'] . '.created_at');
        try {
            $filas = $this->db->select("SELECT DATE($col) AS d, COUNT(*) AS n FROM {$this->c['from']} WHERE {$this->c['where']} AND $col >= (CURDATE() - INTERVAL 6 DAY) GROUP BY DATE($col)");
        } catch (Throwable $e) {
            return [];
        }
        $por = array_column($filas, 'n', 'd');
        $out = [];
        for ($i = 6; $i >= 0; $i--) {
            $out[] = (int)($por[date('Y-m-d', strtotime("-$i day"))] ?? 0);
        }
        return $out;
    }

    /** Cifras con porcentaje (anillo) respecto a la primera, o serie semanal (minigráfico), y pastilla de contexto. */
    public function cifras()
    {
        $out = [];
        $serie = $this->serie();
        $primero = 0.0;
        foreach ($this->c['cifras'] as $i => $f) {
            $v = $this->db->selectOne($f['sql'] . '')['v'] ?? 0;
            $c = $f + ['valor' => $v];
            if ($i === 0) {
                $primero = (float)$v;
            }
            // El anillo compara la parte con SU total: el declarado en 'de' o, si no hay, la primera cifra (misma unidad).
            $total = isset($f['de']) ? (float)($this->db->selectOne($f['de'])['v'] ?? 0) : (empty($f['formato']) ? $primero : 0);
            if (!empty($f['anillo']) && $total > 0) {
                $c['pct'] = (int)round(min((float)$v, $total) / $total * 100);
                $c['pill'] = $c['pct'] . '% del total';
            } elseif ($i === 0 && array_sum($serie) > 0) {
                $c['serie'] = $serie;
                $c['pill'] = '+' . array_sum($serie) . ' en 7 días';
            } elseif (!empty($f['dato'])) {
                $c['pill'] = (string)($this->db->selectOne($f['dato'])['v'] ?? '');
            } else {
                $c['pill'] = '';
            }
            $out[] = $c;
        }
        return $out;
    }

    public function obtener($id)
    {
        return $this->db->selectOne("SELECT {$this->c['select']} FROM {$this->c['from']} WHERE {$this->c['alias']}.id = :id AND ({$this->c['where']})", ['id' => (int)$id]);
    }

    /** Valida y guarda. Devuelve ['ok'=>bool, 'errores'=>[campo=>mensaje], 'id'=>n]. */
    public function guardar(array $d, $id = null)
    {
        $errores = [];
        $datos = [];
        foreach ($this->c['campos'] as $f) {
            $n = $f['name'];
            if (!empty($f['solo_crear']) && $id) {
                continue;
            }
            $v = $d[$n] ?? null;
            if ($f['tipo'] === 'checkbox') {
                $datos[$n] = $v ? 1 : 0;
                continue;
            }
            $v = is_string($v) ? trim($v) : $v;
            if (($v === null || $v === '') && !empty($f['req'])) {
                $errores[$n] = 'Este dato es obligatorio.';
                continue;
            }
            if ($v === null || $v === '') {
                $datos[$n] = ($f['tipo'] === 'select' || $f['tipo'] === 'number') && empty($f['req']) ? null : '';
                continue;
            }
            if ($f['tipo'] === 'number' && !is_numeric($v)) {
                $errores[$n] = 'Escribe un número válido.';
                continue;
            }
            if ($f['tipo'] === 'number' && isset($f['min']) && $v < $f['min']) {
                $errores[$n] = 'El mínimo es ' . $f['min'] . '.';
                continue;
            }
            if ($f['tipo'] === 'select') {
                $validos = array_column($this->opciones($f['opciones']), 0);
                if (!in_array((string)$v, array_map('strval', $validos), true)) {
                    $errores[$n] = 'Elige una opción de la lista.';
                    continue;
                }
            }
            if (!empty($f['email']) && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                $errores[$n] = 'Escribe un correo válido.';
                continue;
            }
            $datos[$n] = is_string($v) ? mb_substr($v, 0, $f['max'] ?? 2000) : $v;
        }
        if ($errores) {
            return ['ok' => false, 'errores' => $errores];
        }
        if (!empty($this->c['antes'])) {
            $datos = ($this->c['antes'])($datos, $id, $d);
            if (isset($datos['__errores'])) {
                return ['ok' => false, 'errores' => $datos['__errores']];
            }
        }
        try {
            if ($id) {
                $this->db->update($this->c['tabla'], $datos, 'id = :__id', ['__id' => (int)$id]);
            } else {
                $id = $this->db->insert($this->c['tabla'], $datos);
            }
        } catch (Exception $e) {
            $dup = stripos($e->getMessage(), 'Duplicate') !== false;
            return ['ok' => false, 'errores' => ['_general' => $dup ? 'Ya existe un registro con ese valor único (correo, código o nombre).' : 'No se pudo guardar.']];
        }
        return ['ok' => true, 'id' => (int)$id];
    }

    public function borrar($id)
    {
        try {
            return $this->db->delete($this->c['tabla'], 'id = :id', ['id' => (int)$id]) > 0 ? null : 'No se encontró el registro.';
        } catch (Exception $e) {
            return 'No se puede borrar: tiene datos relacionados.';
        }
    }
}
