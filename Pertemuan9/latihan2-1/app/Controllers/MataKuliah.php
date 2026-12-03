<?php

namespace App\Controllers;

use App\Models\KrsDetailModel;
use App\Models\MataKuliahModel;
use App\Models\ProdiModel;

class MataKuliah extends BaseController
{
    public function index(): string
    {
        $model = new MataKuliahModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('mata_kuliah.*, prodi.nama AS nama_prodi, prodi.jenjang, jurusan.nama AS nama_jurusan')
            ->join('prodi', 'prodi.id = mata_kuliah.prodi_id')
            ->join('jurusan', 'jurusan.id = prodi.jurusan_id');

        if ($q !== '') {
            $model->groupStart()
                ->like('mata_kuliah.kode', $q)
                ->orLike('mata_kuliah.nama', $q)
                ->orLike('prodi.nama', $q)
                ->groupEnd();
        }

        return view('mata_kuliah/index', [
            'title'       => 'Data Mata Kuliah',
            'q'           => $q,
            'mataKuliah'  => $model->orderBy('mata_kuliah.semester', 'ASC')->orderBy('mata_kuliah.kode', 'ASC')->paginate(10),
            'pager'       => $model->pager,
        ]);
    }

    public function create(): string
    {
        return view('mata_kuliah/form', [
            'title' => 'Tambah Mata Kuliah',
            'row'   => null,
            'prodi' => (new ProdiModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'prodi_id' => 'required|is_natural_no_zero|is_not_unique[prodi.id]',
            'kode'     => 'required|min_length[2]|max_length[15]|is_unique[mata_kuliah.kode]',
            'nama'     => 'required|min_length[3]|max_length[120]',
            'sks'      => 'required|is_natural_no_zero|less_than_equal_to[6]',
            'semester' => 'required|is_natural_no_zero|less_than_equal_to[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new MataKuliahModel())->insert([
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
            'kode'     => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
        ]);

        return redirect()->to('/mata-kuliah')->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function edit($id): string
    {
        return view('mata_kuliah/form', [
            'title' => 'Edit Mata Kuliah',
            'row'   => $this->findOrFail(new MataKuliahModel(), $id),
            'prodi' => (new ProdiModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $model = new MataKuliahModel();
        $this->findOrFail($model, $id);

        $rules = [
            'prodi_id' => 'required|is_natural_no_zero|is_not_unique[prodi.id]',
            'kode'     => "required|min_length[2]|max_length[15]|is_unique[mata_kuliah.kode,id,{$id}]",
            'nama'     => 'required|min_length[3]|max_length[120]',
            'sks'      => 'required|is_natural_no_zero|less_than_equal_to[6]',
            'semester' => 'required|is_natural_no_zero|less_than_equal_to[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
            'kode'     => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
        ]);

        return redirect()->to('/mata-kuliah')->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new MataKuliahModel();
        $this->findOrFail($model, $id);

        $dipakai = (new KrsDetailModel())->where('mata_kuliah_id', $id)->countAllResults();

        if ($dipakai > 0) {
            return redirect()->to('/mata-kuliah')->with('error', 'Mata kuliah tidak dapat dihapus karena sudah diambil pada ' . $dipakai . ' KRS.');
        }

        $model->delete($id);

        return redirect()->to('/mata-kuliah')->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}
