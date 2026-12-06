<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table = 'addresses';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'recipient_name', 'phone', 'address', 'city', 'province', 'postal_code', 'is_default'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    protected $validationRules = [
        'recipient_name' => 'required|min_length[3]|max_length[100]',
        'phone'          => 'required|min_length[8]|max_length[20]',
        'address'        => 'required|min_length[5]',
        'city'           => 'required|min_length[2]|max_length[100]',
        'province'       => 'required|min_length[2]|max_length[100]',
        'postal_code'    => 'required|min_length[3]|max_length[20]',
        'is_default'     => 'in_list[0,1]',
    ];
}
