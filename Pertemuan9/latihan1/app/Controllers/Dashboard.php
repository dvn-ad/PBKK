<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\PesanModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $mhs   = new MahasiswaModel();
        $pesan = new PesanModel();

        $totalMahasiswa = $mhs->countAllResults();
        $totalJurusan   = $mhs->select('jurusan')->distinct()->countAllResults();
        $totalPesan     = $pesan->countAllResults();
        $terbaru        = $mhs->orderBy('id', 'DESC')->limit(5)->findAll();

        return view('dashboard/index', [
            'title'          => 'Dashboard',
            'totalMahasiswa' => $totalMahasiswa,
            'totalJurusan'   => $totalJurusan,
            'totalPesan'     => $totalPesan,
            'terbaru'        => $terbaru,
        ]);
    }
}
