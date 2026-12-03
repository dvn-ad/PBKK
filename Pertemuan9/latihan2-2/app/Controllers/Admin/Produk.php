<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\ProdukModel;

class Produk extends BaseController
{
    protected ProdukModel $produk;
    protected KategoriModel $kategori;

    public function __construct()
    {
        $this->produk   = new ProdukModel();
        $this->kategori = new KategoriModel();
    }

    public function index()
    {
        $cari = trim((string) $this->request->getGet('q'));

        $builder = $this->produk->denganKategori();

        if ($cari !== '') {
            $builder->groupStart()
                ->like('produk.nama', $cari)
                ->orLike('produk.slug', $cari)
                ->groupEnd();
        }

        return $this->render('admin/produk/index', [
            'title'  => 'Kelola Produk',
            'produk' => $builder->orderBy('produk.id', 'DESC')->findAll(),
            'q'      => $cari,
        ]);
    }

    public function create()
    {
        return $this->render('admin/produk/form', [
            'title'       => 'Tambah Produk',
            'produk'      => null,
            'kategoriList' => $this->kategori->semua(),
            'aksi'        => base_url('admin/produk/store'),
        ]);
    }

    public function store()
    {
        $rules = $this->aturanValidasi();

        if (! $this->request->getFile('gambar') || ! $this->request->getFile('gambar')->isValid()) {
            return $this->kembaliDenganError('Gambar produk wajib diunggah (JPG, PNG, atau WEBP, maksimal 2MB).');
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Data produk belum valid. Periksa kembali isian Anda.');
        }

        $file   = $this->request->getFile('gambar');
        $gambar = $file->getRandomName();
        $file->move(FCPATH . 'uploads/produk', $gambar);

        $nama = trim((string) $this->request->getPost('nama'));

        $this->produk->insert([
            'kategori_id' => (int) $this->request->getPost('kategori_id'),
            'nama'        => $nama,
            'slug'        => $this->slugUnik('produk', $nama),
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')),
            'harga'       => (float) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'gambar'      => $gambar,
        ]);

        return redirect()->to('/admin/produk')
            ->with('success', 'Produk "' . $nama . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $produk = $this->produk->find($id);

        if ($produk === null) {
            return redirect()->to('/admin/produk')->with('error', 'Produk tidak ditemukan.');
        }

        return $this->render('admin/produk/form', [
            'title'        => 'Edit Produk',
            'produk'       => $produk,
            'kategoriList' => $this->kategori->semua(),
            'aksi'         => base_url('admin/produk/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $produk = $this->produk->find($id);

        if ($produk === null) {
            return redirect()->to('/admin/produk')->with('error', 'Produk tidak ditemukan.');
        }

        $fileDiupload = $this->request->getFile('gambar');

        if ($fileDiupload !== null
            && $fileDiupload->getError() !== UPLOAD_ERR_NO_FILE
            && ! $fileDiupload->isValid()) {
            return redirect()->back()->withInput()
                ->with('error', 'Gambar gagal diunggah. Pastikan ukurannya tidak melebihi 2MB.');
        }

        if (! $this->validate($this->aturanValidasi())) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Data produk belum valid. Periksa kembali isian Anda.');
        }

        $data = [
            'kategori_id' => (int) $this->request->getPost('kategori_id'),
            'nama'        => trim((string) $this->request->getPost('nama')),
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')),
            'harga'       => (float) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
        ];

        $data['slug'] = $this->slugUnik('produk', $data['nama'], $id);

        $file = $this->request->getFile('gambar');

        if ($file !== null && $file->isValid()) {
            $gambarBaru = $file->getRandomName();
            $file->move(FCPATH . 'uploads/produk', $gambarBaru);

            $this->hapusGambarProduk($produk['gambar']);
            $data['gambar'] = $gambarBaru;
        }

        $this->produk->update($id, $data);

        return redirect()->to('/admin/produk')
            ->with('success', 'Produk "' . $data['nama'] . '" berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $produk = $this->produk->find($id);

        if ($produk === null) {
            return redirect()->to('/admin/produk')->with('error', 'Produk tidak ditemukan.');
        }

        $this->produk->delete($id);
        $this->hapusGambarProduk($produk['gambar']);

        return redirect()->to('/admin/produk')
            ->with('success', 'Produk "' . $produk['nama'] . '" berhasil dihapus.');
    }

    /**
     * Aturan validasi form produk (termasuk gambar bila diunggah).
     */
    protected function aturanValidasi(): array
    {
        $rules = [
            'nama'        => 'required|min_length[3]|max_length[150]',
            'kategori_id' => 'required|is_natural_no_zero|is_not_unique[kategori.id]',
            'harga'       => 'required|numeric|greater_than[0]',
            'stok'        => 'required|is_natural',
            'deskripsi'   => 'permit_empty|max_length[5000]',
        ];

        $file = $this->request->getFile('gambar');

        if ($file !== null && $file->isValid()) {
            $rules['gambar'] = 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpeg,image/png,image/webp]';
        }

        return $rules;
    }
}
