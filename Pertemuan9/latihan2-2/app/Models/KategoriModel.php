<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama', 'slug'];
    protected $useTimestamps    = false;

    /**
     * Semua kategori diurutkan berdasarkan nama.
     */
    public function semua(): array
    {
        return $this->orderBy('nama', 'ASC')->findAll();
    }
}
