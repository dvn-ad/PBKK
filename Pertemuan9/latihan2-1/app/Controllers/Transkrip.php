<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Transkrip extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        $mhsList = (new MahasiswaModel())
            ->select('mahasiswa.*, prodi.nama AS nama_prodi')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->orderBy('mahasiswa.nama', 'ASC')
            ->findAll();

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

        $rows = [];
        if ($mhs) {
            $rows = $db->table('krs_detail')
                ->select('krs_detail.id, mata_kuliah.kode, mata_kuliah.nama, mata_kuliah.sks, nilai.nilai_angka, nilai.nilai_huruf, nilai.bobot, tahun_akademik.id AS ta_id, tahun_akademik.tahun, tahun_akademik.semester')
                ->join('krs', 'krs.id = krs_detail.krs_id')
                ->join('tahun_akademik', 'tahun_akademik.id = krs.tahun_akademik_id')
                ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
                ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left')
                ->where('krs.mahasiswa_id', $mhs['id'])
                ->orderBy('tahun_akademik.tahun', 'ASC')
                ->orderBy("FIELD(tahun_akademik.semester, 'Ganjil', 'Genap')", 'ASC', false)
                ->orderBy('mata_kuliah.semester', 'ASC')
                ->orderBy('mata_kuliah.kode', 'ASC')
                ->get()
                ->getResultArray();
        }

        $semester = [];
        foreach ($rows as $row) {
            $key = $row['ta_id'];
            if (! isset($semester[$key])) {
                $semester[$key] = [
                    'tahun'    => $row['tahun'],
                    'semester' => $row['semester'],
                    'rows'     => [],
                ];
            }
            $semester[$key]['rows'][] = $row;
        }

        $ipk = 0.0;
        $totalSks = 0;
        $mutu = 0.0;
        foreach ($semester as $key => $group) {
            $rekap = hitung_ips($group['rows']);
            $semester[$key]['rekap'] = $rekap;
            $totalSks += $rekap['sks_bernilai'];
            $mutu += $rekap['mutu'];
        }
        if ($totalSks > 0) {
            $ipk = round($mutu / $totalSks, 2);
        }

        return view('transkrip/index', [
            'title'    => 'Transkrip Nilai',
            'mhs'      => $mhs,
            'mhsList'  => $mhsList,
            'semester' => $semester,
            'totalSks' => $totalSks,
            'ipk'      => $ipk,
            'isMhs'    => $this->isMahasiswa(),
        ]);
    }
}
