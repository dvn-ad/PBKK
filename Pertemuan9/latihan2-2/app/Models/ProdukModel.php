<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['kategori_id', 'nama', 'slug', 'deskripsi', 'harga', 'stok', 'gambar'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Query dasar produk beserta nama kategori.
     */
    public function denganKategori()
    {
        return $this->select('produk.*, kategori.nama AS kategori_nama, kategori.slug AS kategori_slug')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left');
    }

    /**
     * Daftar produk untuk katalog storefront.
     */
    public function katalog(?int $kategoriId = null, string $cari = ''): array
    {
        $builder = $this->denganKategori();

        if ($kategoriId !== null) {
            $builder->where('produk.kategori_id', $kategoriId);
        }

        if ($cari !== '') {
            $builder->groupStart()
                ->like('produk.nama', $cari)
                ->orLike('produk.deskripsi', $cari)
                ->groupEnd();
        }

        return $builder->orderBy('produk.created_at', 'DESC')
            ->orderBy('produk.id', 'DESC')
            ->findAll();
    }

    /**
     * Detail produk berdasarkan slug.
     */
    public function cariSlug(string $slug): ?array
    {
        return $this->denganKategori()->where('produk.slug', $slug)->first();
    }

    /**
     * Produk yang stoknya menipis.
     */
    public function stokMenipis(int $batas = 5, int $limit = 10): array
    {
        return $this->denganKategori()
            ->where('produk.stok <=', $batas)
            ->orderBy('produk.stok', 'ASC')
            ->findAll($limit);
    }
}
