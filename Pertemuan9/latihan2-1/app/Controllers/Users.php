<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;

class Users extends BaseController
{
    public function index(): string
    {
        $model = new UserModel();
        $q     = trim((string) $this->request->getGet('q'));

        if ($q !== '') {
            $model->groupStart()
                ->like('name', $q)
                ->orLike('email', $q)
                ->orLike('role', $q)
                ->groupEnd();
        }

        $users = $model->orderBy('role', 'ASC')->orderBy('name', 'ASC')->paginate(10);

        foreach ($users as &$user) {
            $user['ref_nama'] = '-';

            if ($user['role'] === 'dosen' && $user['ref_id']) {
                $ref = (new DosenModel())->find($user['ref_id']);
                $user['ref_nama'] = $ref['nama'] ?? '(data dosen tidak ditemukan)';
            } elseif ($user['role'] === 'mahasiswa' && $user['ref_id']) {
                $ref = (new MahasiswaModel())->find($user['ref_id']);
                $user['ref_nama'] = $ref['nama'] ?? '(data mahasiswa tidak ditemukan)';
            }
        }
        unset($user);

        return view('users/index', [
            'title' => 'Data Pengguna',
            'q'     => $q,
            'users' => $users,
            'pager' => $model->pager,
        ]);
    }

    public function create(): string
    {
        return view('users/form', [
            'title'         => 'Tambah Pengguna',
            'row'           => null,
            'dosenList'     => (new DosenModel())->orderBy('nama', 'ASC')->findAll(),
            'mahasiswaList' => (new MahasiswaModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,dosen,mahasiswa]',
            'ref_id'   => 'permit_empty|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
            'role'     => $this->request->getPost('role'),
            'ref_id'   => $this->refId(),
        ]);

        return redirect()->to('/users')->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function edit($id): string
    {
        return view('users/form', [
            'title'         => 'Edit Pengguna',
            'row'           => $this->findOrFail(new UserModel(), $id),
            'dosenList'     => (new DosenModel())->orderBy('nama', 'ASC')->findAll(),
            'mahasiswaList' => (new MahasiswaModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $model = new UserModel();
        $this->findOrFail($model, $id);

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => "required|valid_email|max_length[120]|is_unique[users.email,id,{$id}]",
            'password' => 'permit_empty|min_length[6]',
            'role'     => 'required|in_list[admin,dosen,mahasiswa]',
            'ref_id'   => 'permit_empty|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'   => trim((string) $this->request->getPost('name')),
            'email'  => strtolower(trim((string) $this->request->getPost('email'))),
            'role'   => $this->request->getPost('role'),
            'ref_id' => $this->refId(),
        ];

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password'] = $password;
        }

        $model->update($id, $data);

        if ((int) $id === (int) $this->user()['id']) {
            session()->set('user', array_merge($this->user(), [
                'name'  => $data['name'],
                'email' => $data['email'],
                'role'  => $data['role'],
            ]));
        }

        return redirect()->to('/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new UserModel();
        $row   = $this->findOrFail($model, $id);

        if ((int) $id === (int) $this->user()['id']) {
            return redirect()->to('/users')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($row['role'] === 'admin' && $model->where('role', 'admin')->countAllResults() <= 1) {
            return redirect()->to('/users')->with('error', 'Akun administrator terakhir tidak dapat dihapus.');
        }

        $model->delete($id);

        return redirect()->to('/users')->with('success', 'Data pengguna berhasil dihapus.');
    }

    private function refId(): ?int
    {
        $ref = $this->request->getPost('ref_id');

        if ($ref === null || $ref === '') {
            return null;
        }

        return (int) $ref;
    }
}
