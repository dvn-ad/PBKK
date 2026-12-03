<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $produkModel  = new ProdukModel();
        $pesananModel = new PesananModel();

        $totalPesanan = $pesananModel->countAllResults();
        $pesananBaru  = (new PesananModel())->semuaDenganUser();

        return $this->render('admin/dashboard', [
            'title'         => 'Dashboard Administrator',
            'totalProduk'   => $produkModel->countAllResults(),
            'totalKategori' => (new KategoriModel())->countAllResults(),
            'totalPesanan'  => $totalPesanan,
            'totalUser'     => (new UserModel())->where('role', 'user')->countAllResults(),
            'pendapatan'    => $pesananModel->totalPendapatan(),
            'stokMenipis'   => (new ProdukModel())->stokMenipis(5, 8),
            'pesananTerbaru' => array_slice($pesananBaru, 0, 6),
        ]);
    }
}
