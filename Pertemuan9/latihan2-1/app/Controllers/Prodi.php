<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\JurusanModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;
use App\Models\ProdiModel;

class Prodi extends BaseController
{
    public function index(): string
    {
        $model = new ProdiModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('prodi.*, jurusan.nama AS nama_jurusan')
            ->select('(SELECT COUNT(*) FROM mahasiswa WHERE mahasiswa.prodi_id = prodi.id) AS jumlah_mahasiswa', false)
            ->join('jurusan', 'jurusan.id = prodi.jurusan_id');

        if ($q !== '') {
            $model->groupStart()
                ->like('prodi.kode', $q)
                ->orLike('prodi.nama', $q)
                ->orLike('jurusan.nama', $q)
                ->groupEnd();
        }

        return view('prodi/index', [
            'title' => 'Data Program Studi',
            'q'     => $q,
            'prodi' => $model->orderBy('prodi.kode', 'ASC')->paginate(10),
            'pager' => $model->pager,
        ]);
    }

    public function create(): string
    {
        return view('prodi/form', [
            'title'    => 'Tambah Program Studi',
            'row'      => null,
            'jurusan'  => (new JurusanModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'jurusan_id' => 'required|is_natural_no_zero|is_not_unique[jurusan.id]',
            'kode'       => 'required|min_length[2]|max_length[10]|is_unique[prodi.kode]',
            'nama'       => 'required|min_length[3]|max_length[100]',
            'jenjang'    => 'required|in_list[S1,D3,S2]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new ProdiModel())->insert([
            'jurusan_id' => (int) $this->request->getPost('jurusan_id'),
            'kode'       => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'       => trim((string) $this->request->getPost('nama')),
            'jenjang'    => $this->request->getPost('jenjang'),
        ]);

        return redirect()->to('/prodi')->with('success', 'Data program studi berhasil ditambahkan.');
    }

    public function edit($id): string
    {
        return view('prodi/form', [
            'title'   => 'Edit Program Studi',
            'row'     => $this->findOrFail(new ProdiModel(), $id),
            'jurusan' => (new JurusanModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $model = new ProdiModel();
        $this->findOrFail($model, $id);

        $rules = [
            'jurusan_id' => 'required|is_natural_no_zero|is_not_unique[jurusan.id]',
            'kode'       => "required|min_length[2]|max_length[10]|is_unique[prodi.kode,id,{$id}]",
            'nama'       => 'required|min_length[3]|max_length[100]',
            'jenjang'    => 'required|in_list[S1,D3,S2]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'jurusan_id' => (int) $this->request->getPost('jurusan_id'),
            'kode'       => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'       => trim((string) $this->request->getPost('nama')),
            'jenjang'    => $this->request->getPost('jenjang'),
        ]);

        return redirect()->to('/prodi')->with('success', 'Data program studi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new ProdiModel();
        $this->findOrFail($model, $id);

        $relasi = [
            'mahasiswa'   => (new MahasiswaModel())->where('prodi_id', $id)->countAllResults(),
            'mata kuliah' => (new MataKuliahModel())->where('prodi_id', $id)->countAllResults(),
            'dosen'       => (new DosenModel())->where('prodi_id', $id)->countAllResults(),
        ];

        foreach ($relasi as $label => $jumlah) {
            if ($jumlah > 0) {
                return redirect()->to('/prodi')->with('error', 'Program studi tidak dapat dihapus karena masih dipakai oleh ' . $jumlah . ' data ' . $label . '.');
            }
        }

        $model->delete($id);

        return redirect()->to('/prodi')->with('success', 'Data program studi berhasil dihapus.');
    }
}
