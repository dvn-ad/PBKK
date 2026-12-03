<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class Kategori extends BaseController
{
    protected KategoriModel $kategori;

    public function __construct()
    {
        $this->kategori = new KategoriModel();
    }

    public function index()
    {
        $db   = \Config\Database::connect();
        $rows = $db->table('kategori')
            ->select('kategori.*, COUNT(produk.id) AS jumlah_produk')
            ->join('produk', 'produk.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->orderBy('kategori.nama', 'ASC')
            ->get()
            ->getResultArray();

        return $this->render('admin/kategori/index', [
            'title'         => 'Kelola Kategori',
            'kategoriList'  => $rows,
        ]);
    }

    public function create()
    {
        return $this->render('admin/kategori/form', [
            'title'    => 'Tambah Kategori',
            'kategori' => null,
            'aksi'     => base_url('admin/kategori/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Nama kategori wajib diisi minimal 3 karakter.');
        }

        $nama = trim((string) $this->request->getPost('nama'));

        if ($this->kategori->where('nama', $nama)->first() !== null) {
            return redirect()->back()->withInput()
                ->with('error', 'Nama kategori sudah digunakan.');
        }

        $this->kategori->insert([
            'nama' => $nama,
            'slug' => $this->slugUnik('kategori', $nama),
        ]);

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori "' . $nama . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $kategori = $this->kategori->find($id);

        if ($kategori === null) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        return $this->render('admin/kategori/form', [
            'title'    => 'Edit Kategori',
            'kategori' => $kategori,
            'aksi'     => base_url('admin/kategori/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $kategori = $this->kategori->find($id);

        if ($kategori === null) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Nama kategori wajib diisi minimal 3 karakter.');
        }

        $nama = trim((string) $this->request->getPost('nama'));

        $duplikat = $this->kategori->where('nama', $nama)->where('id !=', $id)->first();

        if ($duplikat !== null) {
            return redirect()->back()->withInput()
                ->with('error', 'Nama kategori sudah digunakan.');
        }

        $this->kategori->update($id, [
            'nama' => $nama,
            'slug' => $this->slugUnik('kategori', $nama, $id),
        ]);

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori "' . $nama . '" berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $kategori = $this->kategori->find($id);

        if ($kategori === null) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $jumlahProduk = (new \App\Models\ProdukModel())->where('kategori_id', $id)->countAllResults();

        if ($jumlahProduk > 0) {
            return redirect()->to('/admin/kategori')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki ' . $jumlahProduk . ' produk.');
        }

        $this->kategori->delete($id);

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori "' . $kategori['nama'] . '" berhasil dihapus.');
    }
}
