<?php

class ShippingZone extends Model
{
    protected $table = 'shipping_zones';
    protected $fillable = ['name', 'ring', 'price', 'eta_minutes', 'description', 'active'];

    public function active()
    {
        return $this->db->select('SELECT * FROM shipping_zones WHERE active = 1 ORDER BY ring, name');
    }

    public function activeById($id)
    {
        return $this->db->selectOne('SELECT * FROM shipping_zones WHERE id = :i AND active = 1', ['i' => (int)$id]);
    }
}
