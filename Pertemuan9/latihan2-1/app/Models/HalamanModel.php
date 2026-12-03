<?php

namespace App\Models;

use CodeIgniter\Model;

class HalamanModel extends Model
{
    protected $table            = 'halaman';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['slug', 'judul', 'konten'];
    protected $useTimestamps    = false;

    public function bySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }
}
