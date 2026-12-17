<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['role_name', 'description', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'id'        => 'permit_empty|is_natural_no_zero',
        'role_name' => 'required|max_length[50]|is_unique[roles.role_name,id,{id}]',
        'description' => 'permit_empty|max_length[255]',
    ];

    protected $validationMessages = [
        'role_name' => [
            'required' => 'Nama role wajib diisi.',
            'is_unique' => 'Nama role sudah digunakan.',
        ],
    ];

    protected $skipValidation = false;
}
