<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'carts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id'];
    protected $useTimestamps = true;

    public function getOrCreateForUser(int $userId): int
    {
        $cart = $this->where('user_id', $userId)->first();
        if (!$cart) {
            $this->insert(['user_id' => $userId]);
            return $this->getInsertID();
        }
        return $cart['id'];
    }
}
