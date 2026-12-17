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
        'id'            => 'permit_empty|is_natural_no_zero',
        'category_name' => 'required|max_length[100]|is_unique[event_categories.category_name,id,{id}]',
        'description'   => 'permit_empty|max_length[255]',
    ];
}
