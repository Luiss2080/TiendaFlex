<?php

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'name', 'slug', 'short_description', 'description', 'sku', 'price', 'sale_price',
        'category_id', 'brand_id', 'stock', 'image', 'badge', 'featured', 'active',
    ];

    const BASE_SQL = "SELECT p.*, COALESCE(p.sale_price, p.price) AS final_price,
            c.name AS category_name, c.slug AS category_slug, c.color AS category_color, b.name AS brand_name,
            (SELECT ROUND(AVG(r.rating), 1) FROM reviews r WHERE r.product_id = p.id AND r.approved = 1) AS rating,
            (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.approved = 1) AS reviews_count
        FROM products p
        JOIN categories c ON c.id = p.category_id
        LEFT JOIN brands b ON b.id = p.brand_id";

    /** Listado con filtros: q, category, min, max, stock, oferta, orden. */
    public function filter(array $f, $page = 1, $perPage = 12)
    {
        $where = ['p.active = 1'];
        $params = [];
        if (!empty($f['q'])) {
            $where[] = '(p.name LIKE :q1 OR p.short_description LIKE :q2 OR b.name LIKE :q3 OR c.name LIKE :q4)';
            foreach (['q1', 'q2', 'q3', 'q4'] as $k) {
                $params[$k] = '%' . $f['q'] . '%';
            }
        }
        if (!empty($f['category'])) {
            $where[] = 'c.slug = :cat';
            $params['cat'] = $f['category'];
        }
        if (isset($f['min']) && $f['min'] !== '') {
            $where[] = 'COALESCE(p.sale_price, p.price) >= :min';
            $params['min'] = (float)$f['min'];
        }
        if (isset($f['max']) && $f['max'] !== '') {
            $where[] = 'COALESCE(p.sale_price, p.price) <= :max';
            $params['max'] = (float)$f['max'];
        }
        if (!empty($f['stock'])) {
            $where[] = 'p.stock > 0';
        }
        if (!empty($f['oferta'])) {
            $where[] = 'p.sale_price IS NOT NULL';
        }
        $orden = [
            'precio_asc' => 'final_price ASC', 'precio_desc' => 'final_price DESC',
            'nombre' => 'p.name ASC', 'novedad' => 'p.created_at DESC, p.id DESC',
        ][$f['orden'] ?? ''] ?? 'p.featured DESC, p.id ASC';

        $cond = implode(' AND ', $where);
        $total = (int)$this->db->selectOne(
            "SELECT COUNT(*) AS n FROM products p JOIN categories c ON c.id = p.category_id LEFT JOIN brands b ON b.id = p.brand_id WHERE $cond",
            $params
        )['n'];
        $page = max(1, (int)$page);
        $offset = ($page - 1) * $perPage;
        $rows = $this->db->select(self::BASE_SQL . " WHERE $cond ORDER BY $orden LIMIT " . (int)$perPage . " OFFSET $offset", $params);

        return ['data' => $rows, 'total' => $total, 'page' => $page, 'per_page' => $perPage,
            'last_page' => max(1, (int)ceil($total / $perPage))];
    }

    public function bySlug($slug)
    {
        return $this->db->selectOne(self::BASE_SQL . ' WHERE p.slug = :s AND p.active = 1', ['s' => $slug]);
    }

    public function byId($id)
    {
        return $this->db->selectOne(self::BASE_SQL . ' WHERE p.id = :i AND p.active = 1', ['i' => (int)$id]);
    }

    public function byIds(array $ids)
    {
        if (!$ids) {
            return [];
        }
        $ids = array_map('intval', $ids);
        return $this->db->select(self::BASE_SQL . ' WHERE p.active = 1 AND p.id IN (' . implode(',', $ids) . ')');
    }

    public function featured($limit = 8)
    {
        return $this->db->select(self::BASE_SQL . ' WHERE p.active = 1 AND p.featured = 1 AND p.stock > 0 ORDER BY p.id LIMIT ' . (int)$limit);
    }

    public function offers($limit = 4)
    {
        return $this->db->select(self::BASE_SQL . ' WHERE p.active = 1 AND p.sale_price IS NOT NULL AND p.stock > 0
            ORDER BY (p.price - p.sale_price) / p.price DESC LIMIT ' . (int)$limit);
    }

    public function related($product, $limit = 4)
    {
        return $this->db->select(self::BASE_SQL . ' WHERE p.active = 1 AND p.category_id = :c AND p.id <> :i ORDER BY p.featured DESC, p.id LIMIT ' . (int)$limit,
            ['c' => $product['category_id'], 'i' => $product['id']]);
    }

    /** Sugerencias que caben en un presupuesto (Bs), de lo más caro a lo más barato. */
    public function withinBudget($max, $limit = 4)
    {
        return $this->db->select(self::BASE_SQL . ' WHERE p.active = 1 AND p.stock > 0 AND COALESCE(p.sale_price, p.price) <= :m
            ORDER BY final_price DESC, p.featured DESC LIMIT ' . (int)$limit, ['m' => (float)$max]);
    }

    public function priceRange()
    {
        return $this->db->selectOne('SELECT FLOOR(MIN(COALESCE(sale_price, price))) AS min, CEIL(MAX(COALESCE(sale_price, price))) AS max FROM products WHERE active = 1');
    }

    public static function discountPercent($p)
    {
        if (empty($p['sale_price']) || $p['sale_price'] >= $p['price']) {
            return 0;
        }
        return (int)round((1 - $p['sale_price'] / $p['price']) * 100);
    }
}
