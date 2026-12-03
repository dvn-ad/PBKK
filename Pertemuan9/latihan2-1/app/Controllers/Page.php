<?php

namespace App\Controllers;

use App\Models\HalamanModel;
use App\Models\IdentitasModel;
use App\Models\KontakModel;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\ProdiModel;

class Page extends BaseController
{
    public function identitas(): string
    {
        $identitas = (new IdentitasModel())->first();

        $prodi = (new ProdiModel())
            ->select('prodi.*, jurusan.nama AS nama_jurusan')
            ->join('jurusan', 'jurusan.id = prodi.jurusan_id')
            ->orderBy('prodi.nama', 'ASC')
            ->findAll();

        return view('page/identitas', [
            'title'          => 'Identitas Kampus',
            'identitas'      => $identitas,
            'prodi'          => $prodi,
            'totalMahasiswa' => (new MahasiswaModel())->countAllResults(),
            'totalDosen'     => (new DosenModel())->countAllResults(),
        ]);
    }

    public function tentang(): string
    {
        $halaman = (new HalamanModel())->bySlug('tentang-kampus');

        return view('page/tentang', [
            'title'   => 'Tentang Kampus',
            'halaman' => $halaman,
        ]);
    }

    public function informasi(): string
    {
        $halaman = (new HalamanModel())->bySlug('informasi-kampus');

        return view('page/informasi', [
            'title'   => 'Informasi Kampus',
            'halaman' => $halaman,
        ]);
    }

    public function kontak(): string
    {
        return view('page/kontak', [
            'title'     => 'Hubungi Kami',
            'identitas' => (new IdentitasModel())->first(),
        ]);
    }

    public function kontakSend()
    {
        $rules = [
            'nama'   => 'required|min_length[3]|max_length[100]',
            'email'  => 'required|valid_email|max_length[120]',
            'subjek' => 'required|min_length[3]|max_length[150]',
            'pesan'  => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new KontakModel())->insert([
            'nama'       => $this->request->getPost('nama'),
            'email'      => $this->request->getPost('email'),
            'subjek'     => $this->request->getPost('subjek'),
            'pesan'      => $this->request->getPost('pesan'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/kontak')->with('success', 'Terima kasih! Pesan Anda telah kami terima.');
    }
}
