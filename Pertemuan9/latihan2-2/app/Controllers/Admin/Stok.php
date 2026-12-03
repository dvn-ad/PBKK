<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;

class Stok extends BaseController
{
    public function index()
    {
        return $this->render('admin/stok/index', [
            'title'  => 'Manajemen Stok',
            'produk' => (new ProdukModel())->denganKategori()
                ->orderBy('produk.stok', 'ASC')
                ->orderBy('produk.nama', 'ASC')
                ->findAll(),
        ]);
    }

    public function update()
    {
        $input = $this->request->getPost('stok');

        if (! is_array($input) || $input === []) {
            return redirect()->to('/admin/stok')->with('error', 'Tidak ada data stok yang dikirim.');
        }

        $produkModel = new ProdukModel();
        $data        = [];

        foreach ($input as $id => $nilai) {
            $id    = (int) $id;
            $nilai = trim((string) $nilai);

            if ($id < 1 || ! ctype_digit($nilai)) {
                return redirect()->to('/admin/stok')
                    ->with('error', 'Nilai stok harus berupa bilangan bulat positif atau nol.');
            }

            if ($produkModel->find($id) === null) {
                return redirect()->to('/admin/stok')->with('error', 'Produk dengan ID ' . $id . ' tidak ditemukan.');
            }

            $data[] = ['id' => $id, 'stok' => (int) $nilai];
        }

        $produkModel->updateBatch($data, 'id');

        return redirect()->to('/admin/stok')->with('success', 'Stok produk berhasil diperbarui.');
    }
}
