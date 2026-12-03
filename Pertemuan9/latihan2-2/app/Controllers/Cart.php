<?php

namespace App\Controllers;

use App\Models\KeranjangModel;
use App\Models\ProdukModel;

class Cart extends BaseController
{
    protected KeranjangModel $keranjang;
    protected ProdukModel $produk;

    public function __construct()
    {
        $this->keranjang = new KeranjangModel();
        $this->produk    = new ProdukModel();
    }

    public function index()
    {
        $user  = session()->get('user');
        $items = $this->keranjang->isiKeranjang((int) $user['id']);

        $total = 0.0;
        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['harga'] * (int) $item['qty'];
            $total += $item['subtotal'];
        }
        unset($item);

        return $this->render('cart/index', [
            'title' => 'Keranjang Belanja',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add()
    {
        $rules = [
            'produk_id' => 'required|is_natural_no_zero',
            'qty'       => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Produk dan jumlah barang tidak valid.');
        }

        $user   = session()->get('user');
        $userId = (int) $user['id'];
        $id     = (int) $this->request->getPost('produk_id');
        $qty    = (int) $this->request->getPost('qty');

        $produk = $this->produk->find($id);

        if ($produk === null) {
            return $this->kembaliDenganError('Produk tidak ditemukan.');
        }

        if ((int) $produk['stok'] < 1) {
            return $this->kembaliDenganError('Stok produk tersebut sedang habis.');
        }

        $item = $this->keranjang->where('user_id', $userId)->where('produk_id', $id)->first();
        $baru = $qty + ($item !== null ? (int) $item['qty'] : 0);

        if ($baru > (int) $produk['stok']) {
            return $this->kembaliDenganError('Jumlah melebihi stok tersedia (' . $produk['stok'] . ' unit).');
        }

        if ($item !== null) {
            $this->keranjang->update((int) $item['id'], ['qty' => $baru]);
        } else {
            $this->keranjang->insert([
                'user_id'   => $userId,
                'produk_id' => $id,
                'qty'       => $qty,
            ]);
        }

        return redirect()->to('/keranjang')
            ->with('success', $produk['nama'] . ' berhasil ditambahkan ke keranjang.');
    }

    public function update(int $id)
    {
        $rules = [
            'qty' => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Jumlah barang tidak valid.');
        }

        $user = session()->get('user');
        $item = $this->keranjang->itemUser($id, (int) $user['id']);

        if ($item === null) {
            return $this->kembaliDenganError('Item keranjang tidak ditemukan.');
        }

        $produk = $this->produk->find((int) $item['produk_id']);
        $qty    = (int) $this->request->getPost('qty');

        if ($produk === null) {
            return $this->kembaliDenganError('Produk tidak ditemukan.');
        }

        if ($qty > (int) $produk['stok']) {
            return $this->kembaliDenganError('Jumlah melebihi stok tersedia (' . $produk['stok'] . ' unit).');
        }

        $this->keranjang->update($id, ['qty' => $qty]);

        return redirect()->to('/keranjang')->with('success', 'Jumlah barang berhasil diperbarui.');
    }

    public function remove(int $id)
    {
        $user = session()->get('user');
        $item = $this->keranjang->itemUser($id, (int) $user['id']);

        if ($item === null) {
            return $this->kembaliDenganError('Item keranjang tidak ditemukan.');
        }

        $this->keranjang->delete($id);

        return redirect()->to('/keranjang')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
