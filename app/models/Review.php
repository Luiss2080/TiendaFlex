<?php

class Review extends Model
{
    protected $table = 'reviews';
    protected $fillable = ['product_id', 'author', 'rating', 'title', 'comment', 'approved'];

    public function approvedFor($productId, $limit = 10)
    {
        return $this->db->select('SELECT * FROM reviews WHERE product_id = :p AND approved = 1 ORDER BY created_at DESC LIMIT ' . (int)$limit, ['p' => $productId]);
    }

    public function latestApproved($limit = 3)
    {
        return $this->db->select('SELECT r.*, p.name AS product_name, p.slug AS product_slug FROM reviews r
            JOIN products p ON p.id = r.product_id WHERE r.approved = 1 AND r.rating >= 4 ORDER BY r.created_at DESC LIMIT ' . (int)$limit);
    }
}
