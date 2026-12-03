<?php

namespace App\Models;

use CodeIgniter\Model;

class KeranjangModel extends Model
{
    protected $table            = 'keranjang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'produk_id', 'qty'];
    protected $useTimestamps    = false;

    /**
     * Isi keranjang milik user, lengkap dengan data produk.
     */
    public function isiKeranjang(int $userId): array
    {
        return $this->select('keranjang.id, keranjang.user_id, keranjang.produk_id, keranjang.qty,
                produk.nama, produk.slug, produk.harga, produk.stok, produk.gambar')
            ->join('produk', 'produk.id = keranjang.produk_id', 'inner')
            ->where('keranjang.user_id', $userId)
            ->orderBy('keranjang.id', 'ASC')
            ->findAll();
    }

    /**
     * Total jumlah barang (qty) di keranjang.
     */
    public function totalQty(int $userId): int
    {
        $row = $this->selectSum('qty', 'total')
            ->where('user_id', $userId)
            ->first();

        return (int) ($row['total'] ?? 0);
    }

    /**
     * Total nominal belanja di keranjang.
     */
    public function totalHarga(int $userId): float
    {
        $row = $this->select('SUM(keranjang.qty * produk.harga) AS total', false)
            ->join('produk', 'produk.id = keranjang.produk_id', 'inner')
            ->where('keranjang.user_id', $userId)
            ->first();

        return (float) ($row['total'] ?? 0);
    }

    public function itemUser(int $id, int $userId): ?array
    {
        return $this->where('id', $id)->where('user_id', $userId)->first();
    }

    public function kosongkan(int $userId): void
    {
        $this->where('user_id', $userId)->delete();
    }
}
