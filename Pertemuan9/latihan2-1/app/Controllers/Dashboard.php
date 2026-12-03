<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\KontakModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;
use App\Models\ProdiModel;
use App\Models\TahunAkademikModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        $totalMahasiswa  = (new MahasiswaModel())->countAllResults();
        $totalDosen      = (new DosenModel())->countAllResults();
        $totalProdi      = (new ProdiModel())->countAllResults();
        $totalMataKuliah = (new MataKuliahModel())->countAllResults();
        $totalKrs        = (new KrsModel())->countAllResults();
        $totalKontak     = (new KontakModel())->countAllResults();
        $totalUsers      = (new UserModel())->countAllResults();

        if ($this->isMahasiswa()) {
            $totalKrs = (new KrsModel())->where('mahasiswa_id', (int) ($this->user()['ref_id'] ?? 0))->countAllResults();
        }

        $tahunAktif = (new TahunAkademikModel())->aktif();

        $recentQuery = $db->table('krs')
            ->select('krs.*, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, prodi.nama AS nama_prodi, tahun_akademik.tahun, tahun_akademik.semester')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->join('tahun_akademik', 'tahun_akademik.id = krs.tahun_akademik_id');

        if ($this->isMahasiswa()) {
            $recentQuery->where('krs.mahasiswa_id', (int) ($this->user()['ref_id'] ?? 0));
        }

        $recentKrs = $recentQuery
            ->orderBy('krs.created_at', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $prodiStats = $db->table('prodi')
            ->select('prodi.nama, prodi.jenjang, COUNT(mahasiswa.id) AS jumlah')
            ->join('mahasiswa', 'mahasiswa.prodi_id = prodi.id', 'left')
            ->groupBy('prodi.id')
            ->orderBy('prodi.nama', 'ASC')
            ->get()
            ->getResultArray();

        $personal = null;
        $ipk      = 0.0;
        $totalSks = 0;

        if ($this->isMahasiswa() && ! empty($this->user()['ref_id'])) {
            $mhs = (new MahasiswaModel())->find($this->user()['ref_id']);

            if ($mhs) {
                $personal = $db->table('mahasiswa')
                    ->select('mahasiswa.*, prodi.nama AS nama_prodi, prodi.jenjang, jurusan.nama AS nama_jurusan')
                    ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
                    ->join('jurusan', 'jurusan.id = prodi.jurusan_id')
                    ->where('mahasiswa.id', $mhs['id'])
                    ->get()
                    ->getRowArray();

                $nilaiRows = $db->table('krs_detail')
                    ->select('mata_kuliah.sks, nilai.bobot')
                    ->join('krs', 'krs.id = krs_detail.krs_id')
                    ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
                    ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left')
                    ->where('krs.mahasiswa_id', $mhs['id'])
                    ->get()
                    ->getResultArray();

                $rekap    = hitung_ips($nilaiRows);
                $ipk      = $rekap['ips'];
                $totalSks = $rekap['sks_bernilai'];
            }
        }

        $dosenProfile = null;
        if ($this->isDosen() && ! empty($this->user()['ref_id'])) {
            $dosenProfile = (new DosenModel())->find($this->user()['ref_id']);
        }

        return view('dashboard/index', [
            'title'           => 'Dashboard',
            'totalMahasiswa'  => $totalMahasiswa,
            'totalDosen'      => $totalDosen,
            'totalProdi'      => $totalProdi,
            'totalMataKuliah' => $totalMataKuliah,
            'totalKrs'        => $totalKrs,
            'totalKontak'     => $totalKontak,
            'totalUsers'      => $totalUsers,
            'tahunAktif'      => $tahunAktif,
            'recentKrs'       => $recentKrs,
            'prodiStats'      => $prodiStats,
            'personal'        => $personal,
            'ipk'             => $ipk,
            'totalSks'        => $totalSks,
            'dosenProfile'    => $dosenProfile,
        ]);
    }
}
