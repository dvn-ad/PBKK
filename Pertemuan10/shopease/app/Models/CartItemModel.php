<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table = 'cart_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['cart_id', 'product_id', 'quantity'];
    protected $useTimestamps = true;

    public function getItemsWithProducts(int $cartId): array
    {
        return $this->select('cart_items.*, products.name, products.price, products.stock, products.status')
            ->join('products', 'products.id = cart_items.product_id')
            ->where('cart_items.cart_id', $cartId)
            ->findAll();
    }

    public function addOrUpdate(int $cartId, int $productId, int $quantity): bool
    {
        $existing = $this->where('cart_id', $cartId)->where('product_id', $productId)->first();
        if ($existing) {
            return $this->update($existing['id'], ['quantity' => $existing['quantity'] + $quantity]);
        }
        return $this->insert(['cart_id' => $cartId, 'product_id' => $productId, 'quantity' => $quantity]) !== false;
    }

    public function remove(int $cartId, int $productId): bool
    {
        return $this->where('cart_id', $cartId)->where('product_id', $productId)->delete() > 0;
    }
}
