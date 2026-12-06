<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug', 'description', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[100]|is_unique[categories.name]',
        'slug'        => 'required|min_length[3]|max_length[120]|is_unique[categories.slug]',
        'description' => 'permit_empty|string',
        'is_active'   => 'in_list[0,1]',
    ];

    public function getActive(): array
    {
        return $this->where('is_active', 1)->findAll();
    }
}
