<?php

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name', 'slug', 'description', 'icon', 'color', 'featured', 'active', 'sort_order'];

    public function activeWithCount()
    {
        return $this->db->select("SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.active = 1) AS products_count
            FROM categories c WHERE c.active = 1 ORDER BY c.sort_order, c.id");
    }

    public function bySlug($slug)
    {
        return $this->db->selectOne('SELECT * FROM categories WHERE slug = :s AND active = 1', ['s' => $slug]);
    }
}
