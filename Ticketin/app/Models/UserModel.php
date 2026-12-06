<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['role_id', 'name', 'email', 'password', 'phone', 'status', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name'     => 'required|max_length[100]',
        'email'    => 'required|valid_email|max_length[150]|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'phone'    => 'permit_empty|max_length[20]',
        'role_id'  => 'required|integer',
        'status'   => 'required|in_list[active,inactive]',
    ];

    public function getWithRole($userId = null)
    {
        $builder = $this->builder()
            ->select('users.*, roles.role_name')
            ->join('roles', 'roles.id = users.role_id', 'left');
        if ($userId !== null) {
            $builder->where('users.id', $userId);
        }
        return $builder->get()->getResultArray();
    }
}
