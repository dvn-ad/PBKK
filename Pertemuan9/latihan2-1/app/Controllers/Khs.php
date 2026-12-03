<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\TahunAkademikModel;

class Khs extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        $mhsModel = new MahasiswaModel();
        $mhsList  = $mhsModel
            ->select('mahasiswa.*, prodi.nama AS nama_prodi')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->orderBy('mahasiswa.nama', 'ASC')
            ->findAll();

        $taModel = new TahunAkademikModel();
        $taList  = $taModel->orderBy('tahun', 'DESC')->orderBy('semester', 'DESC')->findAll();
        $aktif   = $taModel->aktif();

        $mhs = null;
        if ($this->isMahasiswa()) {
            $mhs = (new MahasiswaModel())
                ->select('mahasiswa.*, prodi.nama AS nama_prodi')
                ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
                ->where('mahasiswa.id', (int) ($this->user()['ref_id'] ?? 0))
                ->first();
        } else {
            $mhsId = (int) ($this->request->getGet('mahasiswa_id') ?: ($mhsList[0]['id'] ?? 0));
            foreach ($mhsList as $item) {
                if ((int) $item['id'] === $mhsId) {
                    $mhs = $item;
                    break;
                }
            }
        }

        $taId = (int) ($this->request->getGet('tahun_akademik_id') ?: ($aktif['id'] ?? ($taList[0]['id'] ?? 0)));
        $ta   = null;
        foreach ($taList as $item) {
            if ((int) $item['id'] === $taId) {
                $ta = $item;
                break;
            }
        }

        $rows  = [];
        $rekap = hitung_ips([]);

        if ($mhs && $ta) {
            $rows = $db->table('krs_detail')
                ->select('krs_detail.id AS krs_detail_id, mata_kuliah.kode, mata_kuliah.nama, mata_kuliah.sks, mata_kuliah.semester, nilai.nilai_angka, nilai.nilai_huruf, nilai.bobot, krs.status')
                ->join('krs', 'krs.id = krs_detail.krs_id')
                ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
                ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left')
                ->where('krs.mahasiswa_id', $mhs['id'])
                ->where('krs.tahun_akademik_id', $ta['id'])
                ->orderBy('mata_kuliah.semester', 'ASC')
                ->orderBy('mata_kuliah.kode', 'ASC')
                ->get()
                ->getResultArray();

            $rekap = hitung_ips($rows);
        }

        $ipkRows = [];
        if ($mhs) {
            $ipkRows = $db->table('krs_detail')
                ->select('mata_kuliah.sks, nilai.bobot')
                ->join('krs', 'krs.id = krs_detail.krs_id')
                ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
                ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left')
                ->where('krs.mahasiswa_id', $mhs['id'])
                ->get()
                ->getResultArray();
        }

        return view('khs/index', [
            'title'   => 'Kartu Hasil Studi',
            'mhs'     => $mhs,
            'mhsList' => $mhsList,
            'ta'      => $ta,
            'taList'  => $taList,
            'rows'    => $rows,
            'rekap'   => $rekap,
            'ipk'     => hitung_ips($ipkRows),
            'isMhs'   => $this->isMahasiswa(),
        ]);
    }
}
