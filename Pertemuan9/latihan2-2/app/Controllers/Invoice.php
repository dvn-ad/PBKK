<?php

namespace App\Controllers;

use App\Models\PesananDetailModel;
use App\Models\PesananModel;

class Invoice extends BaseController
{
    protected PesananModel $pesanan;
    protected PesananDetailModel $detail;

    public function __construct()
    {
        $this->pesanan = new PesananModel();
        $this->detail  = new PesananDetailModel();
    }

    public function index()
    {
        $user = session()->get('user');

        return $this->render('invoice/index', [
            'title'    => 'Invoice Saya',
            'pesanan'  => $this->pesanan->milikUser((int) $user['id']),
        ]);
    }

    public function detail(string $kode)
    {
        $user    = session()->get('user');
        $pesanan = $this->pesanan->cariInvoice($kode, (int) $user['id']);

        if ($pesanan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Invoice tidak ditemukan.');
        }

        return $this->render('invoice/detail', [
            'title'   => 'Invoice ' . $pesanan['kode_invoice'],
            'pesanan' => $pesanan,
            'items'   => $this->detail->milikPesanan((int) $pesanan['id']),
        ]);
    }
}
