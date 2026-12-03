<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;

class Home extends BaseController
{
    protected ProdukModel $produk;
    protected KategoriModel $kategori;

    public function __construct()
    {
        $this->produk   = new ProdukModel();
        $this->kategori = new KategoriModel();
    }

    /**
     * Katalog produk (mendukung pencarian ?q= dan filter ?kategori=).
     */
    public function index()
    {
        $cari          = trim((string) $this->request->getGet('q'));
        $slugKategori  = trim((string) $this->request->getGet('kategori'));
        $kategoriAktif = null;

        if ($slugKategori !== '') {
            $kategoriAktif = $this->kategori->where('slug', $slugKategori)->first();
        }

        $produk = $this->produk->katalog($kategoriAktif['id'] ?? null, $cari);

        return $this->render('home/index', [
            'title'           => 'Katalog Produk',
            'produk'          => $produk,
            'kategoriList'    => $this->kategori->semua(),
            'kategoriAktif'   => $kategoriAktif,
            'q'               => $cari,
        ]);
    }

    /**
     * Katalog berdasarkan kategori (URL: /kategori/{slug}).
     */
    public function kategori(string $slug)
    {
        $kategori = $this->kategori->where('slug', $slug)->first();

        if ($kategori === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $cari = trim((string) $this->request->getGet('q'));

        return $this->render('home/index', [
            'title'         => 'Kategori ' . $kategori['nama'],
            'produk'        => $this->produk->katalog((int) $kategori['id'], $cari),
            'kategoriList'  => $this->kategori->semua(),
            'kategoriAktif' => $kategori,
            'q'             => $cari,
        ]);
    }

    /**
     * Detail produk berdasarkan slug.
     */
    public function detail(string $slug)
    {
        $produk = $this->produk->cariSlug($slug);

        if ($produk === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $terkait = $this->produk->denganKategori()
            ->where('produk.kategori_id', $produk['kategori_id'])
            ->where('produk.id !=', $produk['id'])
            ->orderBy('produk.created_at', 'DESC')
            ->findAll(4);

        return $this->render('home/detail', [
            'title'  => $produk['nama'],
            'produk' => $produk,
            'terkait' => $terkait,
        ]);
    }
}
