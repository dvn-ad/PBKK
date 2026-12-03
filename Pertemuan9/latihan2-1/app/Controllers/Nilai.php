<?php

namespace App\Controllers;

use App\Models\KrsDetailModel;
use App\Models\MahasiswaModel;
use App\Models\NilaiModel;
use App\Models\TahunAkademikModel;

class Nilai extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        $mhsList = (new MahasiswaModel())
            ->select('mahasiswa.id, mahasiswa.nim, mahasiswa.nama')
            ->orderBy('mahasiswa.nama', 'ASC')
            ->findAll();

        $taModel = new TahunAkademikModel();
        $taList  = $taModel->orderBy('tahun', 'DESC')->orderBy('semester', 'DESC')->findAll();
        $aktif   = $taModel->aktif();

        $taParam = $this->request->getGet('tahun_akademik_id');
        $taId    = ($taParam !== null && $taParam !== '')
            ? (int) $taParam
            : (int) ($aktif['id'] ?? ($taList[0]['id'] ?? 0));
        $mhsId = (int) ($this->request->getGet('mahasiswa_id') ?: 0);
        $q     = trim((string) $this->request->getGet('q'));

        $builder = $db->table('krs_detail')
            ->select('krs_detail.id, krs_detail.krs_id, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, mata_kuliah.kode, mata_kuliah.nama AS nama_mk, mata_kuliah.sks, nilai.nilai_angka, nilai.nilai_huruf, nilai.bobot, tahun_akademik.tahun, tahun_akademik.semester')
            ->join('krs', 'krs.id = krs_detail.krs_id')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
            ->join('tahun_akademik', 'tahun_akademik.id = krs.tahun_akademik_id')
            ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left');

        if ($taId > 0) {
            $builder->where('krs.tahun_akademik_id', $taId);
        }
        if ($mhsId > 0) {
            $builder->where('krs.mahasiswa_id', $mhsId);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('mahasiswa.nim', $q)
                ->orLike('mahasiswa.nama', $q)
                ->orLike('mata_kuliah.nama', $q)
                ->orLike('mata_kuliah.kode', $q)
                ->groupEnd();
        }

        $rows = $builder
            ->orderBy('mahasiswa.nama', 'ASC')
            ->orderBy('mata_kuliah.kode', 'ASC')
            ->get()
            ->getResultArray();

        $sudahDinilai = 0;
        foreach ($rows as $row) {
            if ($row['nilai_angka'] !== null) {
                $sudahDinilai++;
            }
        }

        return view('nilai/index', [
            'title'        => 'Input Nilai',
            'rows'         => $rows,
            'mhsList'      => $mhsList,
            'taList'       => $taList,
            'taId'         => $taId,
            'mhsId'        => $mhsId,
            'q'            => $q,
            'sudahDinilai' => $sudahDinilai,
            'total'        => count($rows),
        ]);
    }

    public function save($id)
    {
        $detailModel = new KrsDetailModel();
        $detail      = $detailModel->find($id);

        if (! $detail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Detail KRS tidak ditemukan.');
        }

        $rules = [
            'nilai_angka' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Nilai harus berupa angka antara 0 sampai 100.');
        }

        $angka = round((float) $this->request->getPost('nilai_angka'), 2);
        $huruf = nilai_huruf($angka);
        $bobot = nilai_bobot($huruf);

        $nilaiModel = new NilaiModel();
        $existing   = $nilaiModel->where('krs_detail_id', $id)->first();

        $data = [
            'krs_detail_id' => $id,
            'nilai_angka'   => $angka,
            'nilai_huruf'   => $huruf,
            'bobot'         => $bobot,
        ];

        if ($existing) {
            $nilaiModel->update($existing['id'], $data);
        } else {
            $nilaiModel->insert($data);
        }

        return redirect()->to('/nilai')->with('success', 'Nilai berhasil disimpan: ' . number_format($angka, 2) . ' (' . $huruf . ' / bobot ' . number_format($bobot, 2) . ').');
    }
}
