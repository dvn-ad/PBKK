<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'password_hash', 'role', 'phone', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[100]',
        'email'       => 'required|valid_email|is_unique[users.email]',
        'password'    => 'required|min_length[6]',
        'role'        => 'in_list[admin,customer,operator]',
        'phone'       => 'permit_empty|max_length[20]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'Email sudah terdaftar.',
        ],
    ];

    public function getByEmail(string $email): ?array
    {
        return $this->where('email', $email)->where('is_active', 1)->first();
    }

    public function getCustomers(): array
    {
        return $this->where('role', 'customer')->findAll();
    }
}
