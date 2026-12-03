<?php

namespace App\Controllers;

use App\Models\KeranjangModel;
use App\Models\PesananDetailModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;

class Checkout extends BaseController
{
    protected KeranjangModel $keranjang;
    protected ProdukModel $produk;
    protected PesananModel $pesanan;
    protected PesananDetailModel $detail;

    public function __construct()
    {
        $this->keranjang = new KeranjangModel();
        $this->produk    = new ProdukModel();
        $this->pesanan   = new PesananModel();
        $this->detail    = new PesananDetailModel();
    }

    public function index()
    {
        $user  = session()->get('user');
        $items = $this->keranjang->isiKeranjang((int) $user['id']);

        if ($items === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang Anda masih kosong.');
        }

        $total = 0.0;
        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['harga'] * (int) $item['qty'];
            $total += $item['subtotal'];
        }
        unset($item);

        return $this->render('checkout/index', [
            'title'    => 'Checkout Pesanan',
            'items'    => $items,
            'total'    => $total,
            'pembeli'  => $this->userLogin(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_penerima' => 'required|min_length[3]|max_length[100]',
            'alamat'        => 'required|min_length[10]|max_length[1000]',
            'telepon'       => 'required|min_length[8]|max_length[25]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Data pengiriman belum lengkap atau tidak valid.');
        }

        $user  = session()->get('user');
        $items = $this->keranjang->isiKeranjang((int) $user['id']);

        if ($items === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang Anda masih kosong.');
        }

        $total = 0.0;
        foreach ($items as $item) {
            $total += (float) $item['harga'] * (int) $item['qty'];
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Validasi stok terkini sebelum membuat pesanan.
            foreach ($items as $item) {
                $stok = $db->table('produk')->select('stok')->where('id', (int) $item['produk_id'])->get()->getRowArray();

                if ($stok === null || (int) $stok['stok'] < (int) $item['qty']) {
                    throw new \RuntimeException('Stok untuk ' . $item['nama'] . ' tidak mencukupi. Silakan perbarui keranjang.');
                }
            }

            $kodeInvoice = $this->pesanan->buatKodeInvoice();

            $db->table('pesanan')->insert([
                'user_id'       => (int) $user['id'],
                'kode_invoice'  => $kodeInvoice,
                'nama_penerima' => trim((string) $this->request->getPost('nama_penerima')),
                'alamat'        => trim((string) $this->request->getPost('alamat')),
                'telepon'       => trim((string) $this->request->getPost('telepon')),
                'total'         => $total,
                'status'        => 'pending',
                'created_at'    => date('Y-m-d H:i:s'),
            ]);

            $pesananId = (int) $db->insertID();

            foreach ($items as $item) {
                $qty      = (int) $item['qty'];
                $subtotal = (float) $item['harga'] * $qty;

                $db->table('pesanan_detail')->insert([
                    'pesanan_id'  => $pesananId,
                    'produk_id'   => (int) $item['produk_id'],
                    'nama_produk' => $item['nama'],
                    'harga'       => (float) $item['harga'],
                    'qty'         => $qty,
                    'subtotal'    => $subtotal,
                ]);

                $update = $db->table('produk')
                    ->where('id', (int) $item['produk_id'])
                    ->where('stok >=', $qty)
                    ->set('stok', 'stok - ' . $qty, false)
                    ->update();

                if (! $update || $db->affectedRows() !== 1) {
                    throw new \RuntimeException('Gagal memperbarui stok ' . $item['nama'] . '.');
                }
            }

            $db->table('keranjang')->where('user_id', (int) $user['id'])->delete();

            if (! $db->transCommit()) {
                throw new \RuntimeException('Transaksi pesanan gagal disimpan.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/checkout')->with('error', $e->getMessage());
        }

        return redirect()->to('/checkout/konfirmasi/' . $kodeInvoice)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran sesuai instruksi.');
    }

    /**
     * Halaman konfirmasi / instruksi pembayaran setelah checkout.
     */
    public function konfirmasi(string $kode)
    {
        $user    = session()->get('user');
        $pesanan = $this->pesanan->cariInvoice($kode, (int) $user['id']);

        if ($pesanan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Invoice tidak ditemukan.');
        }

        return $this->render('checkout/konfirmasi', [
            'title'   => 'Konfirmasi Pembayaran',
            'pesanan' => $pesanan,
            'items'   => $this->detail->milikPesanan((int) $pesanan['id']),
        ]);
    }

    /**
     * Pengguna mengonfirmasi bahwa pembayaran sudah dilakukan.
     */
    public function bayar(string $kode)
    {
        $user    = session()->get('user');
        $pesanan = $this->pesanan->cariInvoice($kode, (int) $user['id']);

        if ($pesanan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Invoice tidak ditemukan.');
        }

        if ($pesanan['status'] !== 'pending') {
            return redirect()->to('/invoice/' . $kode)
                ->with('error', 'Status pesanan ini tidak dapat dikonfirmasi lagi.');
        }

        $this->pesanan->update((int) $pesanan['id'], ['status' => 'dibayar']);

        return redirect()->to('/invoice/' . $kode)
            ->with('success', 'Konfirmasi pembayaran diterima. Pesanan akan segera diproses.');
    }
}
