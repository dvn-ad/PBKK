<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\ProdiModel;
use App\Models\UserModel;

class Mahasiswa extends BaseController
{
    public function index(): string
    {
        $model = new MahasiswaModel();
        $q     = trim((string) $this->request->getGet('q'));

        $model->select('mahasiswa.*, prodi.nama AS nama_prodi, prodi.jenjang, jurusan.nama AS nama_jurusan')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->join('jurusan', 'jurusan.id = prodi.jurusan_id');

        if ($q !== '') {
            $model->groupStart()
                ->like('mahasiswa.nim', $q)
                ->orLike('mahasiswa.nama', $q)
                ->orLike('prodi.nama', $q)
                ->groupEnd();
        }

        return view('mahasiswa/index', [
            'title'     => 'Data Mahasiswa',
            'q'         => $q,
            'mahasiswa' => $model->orderBy('mahasiswa.nim', 'ASC')->paginate(10),
            'pager'     => $model->pager,
        ]);
    }

    public function create(): string
    {
        return view('mahasiswa/form', [
            'title' => 'Tambah Mahasiswa',
            'row'   => null,
            'prodi' => (new ProdiModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nim'           => 'required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim]',
            'nama'          => 'required|min_length[3]|max_length[100]',
            'prodi_id'      => 'required|is_natural_no_zero|is_not_unique[prodi.id]',
            'angkatan'      => 'required|integer|greater_than_equal_to[2000]|less_than_equal_to[2100]',
            'email'         => 'permit_empty|valid_email|max_length[120]',
            'jenis_kelamin' => 'required|in_list[L,P]',
            'alamat'        => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new MahasiswaModel())->insert([
            'nim'           => trim((string) $this->request->getPost('nim')),
            'nama'          => trim((string) $this->request->getPost('nama')),
            'prodi_id'      => (int) $this->request->getPost('prodi_id'),
            'angkatan'      => (int) $this->request->getPost('angkatan'),
            'email'         => trim((string) $this->request->getPost('email')),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($id): string
    {
        return view('mahasiswa/form', [
            'title' => 'Edit Mahasiswa',
            'row'   => $this->findOrFail(new MahasiswaModel(), $id),
            'prodi' => (new ProdiModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $model = new MahasiswaModel();
        $this->findOrFail($model, $id);

        $rules = [
            'nim'           => "required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim,id,{$id}]",
            'nama'          => 'required|min_length[3]|max_length[100]',
            'prodi_id'      => 'required|is_natural_no_zero|is_not_unique[prodi.id]',
            'angkatan'      => 'required|integer|greater_than_equal_to[2000]|less_than_equal_to[2100]',
            'email'         => 'permit_empty|valid_email|max_length[120]',
            'jenis_kelamin' => 'required|in_list[L,P]',
            'alamat'        => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'nim'           => trim((string) $this->request->getPost('nim')),
            'nama'          => trim((string) $this->request->getPost('nama')),
            'prodi_id'      => (int) $this->request->getPost('prodi_id'),
            'angkatan'      => (int) $this->request->getPost('angkatan'),
            'email'         => trim((string) $this->request->getPost('email')),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new MahasiswaModel();
        $this->findOrFail($model, $id);

        db_connect()->table('users')
            ->where('role', 'mahasiswa')
            ->where('ref_id', $id)
            ->update(['ref_id' => null]);

        $model->delete($id);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
