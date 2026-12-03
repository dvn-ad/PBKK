<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsDetailModel extends Model
{
    protected $table            = 'krs_detail';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['krs_id', 'mata_kuliah_id'];
    protected $useTimestamps    = false;
}
