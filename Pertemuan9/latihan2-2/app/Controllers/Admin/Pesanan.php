<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananDetailModel;
use App\Models\PesananModel;

class Pesanan extends BaseController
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
        $status = (string) $this->request->getGet('status');
        $valid  = ['pending', 'dibayar', 'dikirim', 'selesai'];

        if (! in_array($status, $valid, true)) {
            $status = '';
        }

        return $this->render('admin/pesanan/index', [
            'title'       => 'Kelola Pesanan',
            'pesanan'     => $this->pesanan->semuaDenganUser($status !== '' ? $status : null),
            'statusAktif' => $status,
        ]);
    }

    public function detail(int $id)
    {
        $pesanan = $this->pesanan->denganUser($id);

        if ($pesanan === null) {
            return redirect()->to('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        return $this->render('admin/pesanan/detail', [
            'title'   => 'Detail Pesanan #' . $pesanan['kode_invoice'],
            'pesanan' => $pesanan,
            'items'   => $this->detail->milikPesanan($id),
        ]);
    }

    public function updateStatus(int $id)
    {
        $pesanan = $this->pesanan->find($id);

        if ($pesanan === null) {
            return redirect()->to('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $status = (string) $this->request->getPost('status');
        $valid  = ['pending', 'dibayar', 'dikirim', 'selesai'];

        if (! in_array($status, $valid, true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

        $this->pesanan->update($id, ['status' => $status]);

        return redirect()->back()
            ->with('success', 'Status pesanan ' . $pesanan['kode_invoice'] . ' diubah menjadi "' . status_label($status) . '".');
    }
}
