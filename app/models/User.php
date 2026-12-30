<?php

class User extends Model
{
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'ci', 'zone', 'active', 'is_demo'];

    public function byEmail($email)
    {
        return $this->db->selectOne('SELECT * FROM users WHERE email = :e', ['e' => mb_strtolower(trim($email))]);
    }
}
