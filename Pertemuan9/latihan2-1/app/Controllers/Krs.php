<?php

namespace App\Controllers;

use App\Models\KrsDetailModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;
use App\Models\TahunAkademikModel;

class Krs extends BaseController
{
    public function index(): string
    {
        $model = new KrsModel();

        $model->select('krs.*, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, prodi.nama AS nama_prodi, tahun_akademik.tahun, tahun_akademik.semester, tahun_akademik.status AS status_ta')
            ->select('(SELECT COUNT(*) FROM krs_detail WHERE krs_detail.krs_id = krs.id) AS jumlah_mk', false)
            ->select('(SELECT COALESCE(SUM(mata_kuliah.sks), 0) FROM krs_detail JOIN mata_kuliah ON mata_kuliah.id = krs_detail.mata_kuliah_id WHERE krs_detail.krs_id = krs.id) AS total_sks', false)
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->join('tahun_akademik', 'tahun_akademik.id = krs.tahun_akademik_id');

        if ($this->isMahasiswa()) {
            $model->where('krs.mahasiswa_id', (int) ($this->user()['ref_id'] ?? 0));
        }

        $tahunAktif = (new TahunAkademikModel())->aktif();

        return view('krs/index', [
            'title'      => 'Kartu Rencana Studi',
            'krs'        => $model->orderBy('krs.created_at', 'DESC')->paginate(10),
            'pager'      => $model->pager,
            'tahunAktif' => $tahunAktif,
            'isMhs'      => $this->isMahasiswa(),
        ]);
    }

    public function create(): string
    {
        $user = $this->user();
        $mhs  = ! empty($user['ref_id']) ? (new MahasiswaModel())->find($user['ref_id']) : null;
        $ta   = (new TahunAkademikModel())->aktif();

        if (! $mhs) {
            return redirect()->to('/krs')->with('error', 'Data mahasiswa untuk akun ini tidak ditemukan.');
        }

        if (! $ta) {
            return redirect()->to('/krs')->with('error', 'Belum ada tahun akademik aktif. Hubungi administrator.');
        }

        $krs = (new KrsModel())
            ->where('mahasiswa_id', $mhs['id'])
            ->where('tahun_akademik_id', $ta['id'])
            ->first();

        $sudahDiambil = [];
        if ($krs) {
            $sudahDiambil = array_column(
                (new KrsDetailModel())->where('krs_id', $krs['id'])->findAll(),
                'mata_kuliah_id'
            );
        }

        $mataKuliah = (new MataKuliahModel())
            ->select('mata_kuliah.*, prodi.nama AS nama_prodi')
            ->join('prodi', 'prodi.id = mata_kuliah.prodi_id')
            ->orderBy('prodi.nama', 'ASC')
            ->orderBy('mata_kuliah.semester', 'ASC')
            ->orderBy('mata_kuliah.kode', 'ASC')
            ->findAll();

        return view('krs/create', [
            'title'        => 'Tambah KRS',
            'mahasiswa'    => $mhs,
            'tahunAktif'   => $ta,
            'krs'          => $krs,
            'mataKuliah'   => $mataKuliah,
            'sudahDiambil' => array_map('intval', $sudahDiambil),
        ]);
    }

    public function store()
    {
        $user = $this->user();
        $mhs  = ! empty($user['ref_id']) ? (new MahasiswaModel())->find($user['ref_id']) : null;
        $ta   = (new TahunAkademikModel())->aktif();

        if (! $mhs) {
            return redirect()->to('/krs')->with('error', 'Data mahasiswa untuk akun ini tidak ditemukan.');
        }

        if (! $ta) {
            return redirect()->to('/krs')->with('error', 'Belum ada tahun akademik aktif.');
        }

        $ids = $this->request->getPost('mata_kuliah_ids');
        $ids = is_array($ids) ? array_values(array_unique(array_map('intval', $ids))) : [];

        if ($ids === []) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu mata kuliah.');
        }

        $valid = (new MataKuliahModel())
            ->whereIn('id', $ids)
            ->findAll();

        if ($valid === []) {
            return redirect()->back()->withInput()->with('error', 'Mata kuliah yang dipilih tidak valid.');
        }

        $db = db_connect();
        $db->transStart();

        $krsModel = new KrsModel();
        $krs      = $krsModel
            ->where('mahasiswa_id', $mhs['id'])
            ->where('tahun_akademik_id', $ta['id'])
            ->first();

        if (! $krs) {
            $krsId = $krsModel->insert([
                'mahasiswa_id'      => $mhs['id'],
                'tahun_akademik_id' => $ta['id'],
                'status'            => 'draft',
            ], true);
        } else {
            $krsId = $krs['id'];
        }

        $detailModel  = new KrsDetailModel();
        $sudahDiambil = array_map(
            'intval',
            array_column($detailModel->where('krs_id', $krsId)->findAll(), 'mata_kuliah_id')
        );

        $ditambahkan = 0;
        foreach ($valid as $mk) {
            if (in_array((int) $mk['id'], $sudahDiambil, true)) {
                continue;
            }

            $detailModel->insert([
                'krs_id'         => $krsId,
                'mata_kuliah_id' => $mk['id'],
            ]);
            $ditambahkan++;
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan KRS. Silakan coba lagi.');
        }

        if ($ditambahkan === 0) {
            return redirect()->to('/krs')->with('error', 'Semua mata kuliah yang dipilih sudah ada pada KRS Anda.');
        }

        return redirect()->to('/krs')->with('success', $ditambahkan . ' mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function detail($id)
    {
        $krsModel = new KrsModel();
        $krs      = $krsModel->find($id);

        if (! $krs) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('KRS tidak ditemukan.');
        }

        if (! $this->canView($krs)) {
            return $this->forbidden();
        }

        $db = db_connect();

        $header = $db->table('krs')
            ->select('krs.*, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, mahasiswa.angkatan, prodi.nama AS nama_prodi, tahun_akademik.tahun, tahun_akademik.semester, tahun_akademik.status AS status_ta')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->join('tahun_akademik', 'tahun_akademik.id = krs.tahun_akademik_id')
            ->where('krs.id', $id)
            ->get()
            ->getRowArray();

        $detail = $db->table('krs_detail')
            ->select('krs_detail.*, mata_kuliah.kode, mata_kuliah.nama, mata_kuliah.sks, mata_kuliah.semester, nilai.nilai_angka, nilai.nilai_huruf, nilai.bobot')
            ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
            ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left')
            ->where('krs_detail.krs_id', $id)
            ->orderBy('mata_kuliah.semester', 'ASC')
            ->orderBy('mata_kuliah.kode', 'ASC')
            ->get()
            ->getResultArray();

        return view('krs/detail', [
            'title'  => 'Detail KRS',
            'header' => $header,
            'detail' => $detail,
            'rekap'  => hitung_ips($detail),
            'isMhs'  => $this->isMahasiswa(),
        ]);
    }

    public function delete($id)
    {
        $model = new KrsModel();
        $krs   = $model->find($id);

        if (! $krs) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('KRS tidak ditemukan.');
        }

        if (! $this->canManage($krs)) {
            return $this->forbidden();
        }

        $model->delete($id);

        return redirect()->to('/krs')->with('success', 'KRS berhasil dihapus.');
    }

    public function detailDelete($id)
    {
        $detailModel = new KrsDetailModel();
        $detail      = $detailModel->find($id);

        if (! $detail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Detail KRS tidak ditemukan.');
        }

        $krs = (new KrsModel())->find($detail['krs_id']);

        if (! $krs || ! $this->canManage($krs)) {
            return $this->forbidden();
        }

        $detailModel->delete($id);

        return redirect()->to('/krs/detail/' . $krs['id'])->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    private function canView(array $krs): bool
    {
        if ($this->isAdmin() || $this->isDosen()) {
            return true;
        }

        if ($this->isMahasiswa()) {
            return (int) $krs['mahasiswa_id'] === (int) ($this->user()['ref_id'] ?? 0);
        }

        return false;
    }

    private function canManage(array $krs): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isMahasiswa()) {
            return (int) $krs['mahasiswa_id'] === (int) ($this->user()['ref_id'] ?? 0);
        }

        return false;
    }
}
