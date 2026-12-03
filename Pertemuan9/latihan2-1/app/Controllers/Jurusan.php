<?php

namespace App\Controllers;

use App\Models\JurusanModel;
use App\Models\ProdiModel;

class Jurusan extends BaseController
{
    public function index(): string
    {
        $model = new JurusanModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('jurusan.*')
            ->select('(SELECT COUNT(*) FROM prodi WHERE prodi.jurusan_id = jurusan.id) AS jumlah_prodi', false);

        if ($q !== '') {
            $model->groupStart()
                ->like('jurusan.kode', $q)
                ->orLike('jurusan.nama', $q)
                ->groupEnd();
        }

        return view('jurusan/index', [
            'title'   => 'Data Jurusan',
            'q'       => $q,
            'jurusan' => $model->orderBy('jurusan.kode', 'ASC')->paginate(10),
            'pager'   => $model->pager,
        ]);
    }

    public function create(): string
    {
        return view('jurusan/form', [
            'title' => 'Tambah Jurusan',
            'row'   => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'kode' => 'required|min_length[2]|max_length[10]|is_unique[jurusan.kode]',
            'nama' => 'required|min_length[3]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new JurusanModel())->insert([
            'kode' => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama' => trim((string) $this->request->getPost('nama')),
        ]);

        return redirect()->to('/jurusan')->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function edit($id): string
    {
        return view('jurusan/form', [
            'title' => 'Edit Jurusan',
            'row'   => $this->findOrFail(new JurusanModel(), $id),
        ]);
    }

    public function update($id)
    {
        $model = new JurusanModel();
        $this->findOrFail($model, $id);

        $rules = [
            'kode' => "required|min_length[2]|max_length[10]|is_unique[jurusan.kode,id,{$id}]",
            'nama' => 'required|min_length[3]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'kode' => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama' => trim((string) $this->request->getPost('nama')),
        ]);

        return redirect()->to('/jurusan')->with('success', 'Data jurusan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new JurusanModel();
        $this->findOrFail($model, $id);

        $jumlahProdi = (new ProdiModel())->where('jurusan_id', $id)->countAllResults();

        if ($jumlahProdi > 0) {
            return redirect()->to('/jurusan')->with('error', 'Jurusan tidak dapat dihapus karena masih memiliki ' . $jumlahProdi . ' program studi.');
        }

        $model->delete($id);

        return redirect()->to('/jurusan')->with('success', 'Data jurusan berhasil dihapus.');
    }
}
