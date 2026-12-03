<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\ProdiModel;

class Dosen extends BaseController
{
    public function index(): string
    {
        $model = new DosenModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('dosen.*, prodi.nama AS nama_prodi, prodi.jenjang')
            ->join('prodi', 'prodi.id = dosen.prodi_id');

        if ($q !== '') {
            $model->groupStart()
                ->like('dosen.nidn', $q)
                ->orLike('dosen.nama', $q)
                ->orLike('dosen.email', $q)
                ->orLike('prodi.nama', $q)
                ->groupEnd();
        }

        return view('dosen/index', [
            'title' => 'Data Dosen',
            'q'     => $q,
            'dosen' => $model->orderBy('dosen.nama', 'ASC')->paginate(10),
            'pager' => $model->pager,
        ]);
    }

    public function create(): string
    {
        return view('dosen/form', [
            'title' => 'Tambah Dosen',
            'row'   => null,
            'prodi' => (new ProdiModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nidn'     => 'required|min_length[5]|max_length[20]|is_unique[dosen.nidn]',
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'permit_empty|valid_email|max_length[120]',
            'prodi_id' => 'required|is_natural_no_zero|is_not_unique[prodi.id]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new DosenModel())->insert([
            'nidn'     => trim((string) $this->request->getPost('nidn')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => trim((string) $this->request->getPost('email')),
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
        ]);

        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit($id): string
    {
        return view('dosen/form', [
            'title' => 'Edit Dosen',
            'row'   => $this->findOrFail(new DosenModel(), $id),
            'prodi' => (new ProdiModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $model = new DosenModel();
        $this->findOrFail($model, $id);

        $rules = [
            'nidn'     => "required|min_length[5]|max_length[20]|is_unique[dosen.nidn,id,{$id}]",
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'permit_empty|valid_email|max_length[120]',
            'prodi_id' => 'required|is_natural_no_zero|is_not_unique[prodi.id]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'nidn'     => trim((string) $this->request->getPost('nidn')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => trim((string) $this->request->getPost('email')),
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
        ]);

        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new DosenModel();
        $this->findOrFail($model, $id);

        db_connect()->table('users')
            ->where('role', 'dosen')
            ->where('ref_id', $id)
            ->update(['ref_id' => null]);

        $model->delete($id);

        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil dihapus.');
    }
}
