<?php

namespace App\Models;

use CodeIgniter\Model;

class EventCategoryModel extends Model
{
    protected $table = 'event_categories';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['category_name', 'description', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'category_name' => 'required|max_length[100]|is_unique[event_categories.category_name,id,{id}]',
        'description'   => 'permit_empty|max_length[255]',
    ];
}
