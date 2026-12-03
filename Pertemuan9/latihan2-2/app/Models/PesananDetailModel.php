<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananDetailModel extends Model
{
    protected $table            = 'pesanan_detail';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['pesanan_id', 'produk_id', 'nama_produk', 'harga', 'qty', 'subtotal'];
    protected $useTimestamps    = false;

    public function milikPesanan(int $pesananId): array
    {
        return $this->where('pesanan_id', $pesananId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
