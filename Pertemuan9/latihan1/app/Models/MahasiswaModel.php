<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nim', 'nama', 'jurusan', 'angkatan', 'email', 'foto'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'nim'      => 'required|min_length[5]|max_length[20]',
        'nama'     => 'required|min_length[3]|max_length[100]',
        'jurusan'  => 'required',
        'angkatan' => 'required|integer',
        'email'    => 'permit_empty|valid_email',
    ];
}
