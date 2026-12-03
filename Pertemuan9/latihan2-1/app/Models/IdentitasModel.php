<?php

namespace App\Models;

use CodeIgniter\Model;

class IdentitasModel extends Model
{
    protected $table            = 'identitas';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_kampus', 'alamat', 'telepon', 'email', 'website'];
    protected $useTimestamps    = false;
}
