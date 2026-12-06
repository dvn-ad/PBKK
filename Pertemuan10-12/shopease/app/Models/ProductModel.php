<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'category_id' => 'required|integer|is_not_unique[categories.id]',
        'name'        => 'required|min_length[3]|max_length[150]',
        'slug'        => 'permit_empty|max_length[150]',
        'description' => 'permit_empty',
        'price'       => 'required|decimal',
        'stock'       => 'required|integer|greater_than_equal_to[0]',
        'image'       => 'permit_empty|max_length[255]',
        'status'      => 'in_list[active,inactive]',
    ];

    public function getActive(): array
    {
        return $this->where('status', 'active')->findAll();
    }

    public function getWithCategory()
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->findAll();
    }

    public function decreaseStock(int $productId, int $quantity): bool
    {
        $product = $this->find($productId);
        if (!$product || $product['stock'] < $quantity) {
            return false;
        }
        return $this->update($productId, ['stock' => $product['stock'] - $quantity]);
    }
}
