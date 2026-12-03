<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected MahasiswaModel $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));

        if ($q !== '') {
            $this->model->groupStart()
                ->like('nama', $q)
                ->orLike('nim', $q)
                ->orLike('jurusan', $q)
                ->groupEnd();
        }

        return view('mahasiswa/index', [
            'title'     => 'Data Mahasiswa',
            'mahasiswa' => $this->model->orderBy('nama', 'ASC')->paginate(5),
            'pager'     => $this->model->pager,
            'q'         => $q,
        ]);
    }

    public function create(): string
    {
        return view('mahasiswa/form', [
            'title' => 'Tambah Mahasiswa',
            'row'   => null,
        ]);
    }

    public function store()
    {
        $rules = $this->rules();

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->payload();
        $data['foto'] = $this->uploadFoto();

        $this->model->save($data);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->model->find($id);

        if (! $row) {
            return redirect()->to('/mahasiswa')->with('error', 'Data tidak ditemukan.');
        }

        return view('mahasiswa/form', [
            'title' => 'Edit Mahasiswa',
            'row'   => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->model->find($id);

        if (! $row) {
            return redirect()->to('/mahasiswa')->with('error', 'Data tidak ditemukan.');
        }

        $rules = $this->rules();

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->payload();

        $foto = $this->uploadFoto();
        if ($foto !== null) {
            if (! empty($row['foto']) && is_file(FCPATH . 'uploads/' . $row['foto'])) {
                @unlink(FCPATH . 'uploads/' . $row['foto']);
            }
            $data['foto'] = $foto;
        }

        $this->model->update($id, $data);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $row = $this->model->find($id);

        if ($row) {
            if (! empty($row['foto']) && is_file(FCPATH . 'uploads/' . $row['foto'])) {
                @unlink(FCPATH . 'uploads/' . $row['foto']);
            }
            $this->model->delete($id);
        }

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nim'      => 'required|min_length[5]|max_length[20]',
            'nama'     => 'required|min_length[3]|max_length[100]',
            'jurusan'  => 'required',
            'angkatan' => 'required|integer|greater_than[1999]',
            'email'    => 'permit_empty|valid_email',
        ];
    }

    private function payload(): array
    {
        return [
            'nim'      => $this->request->getPost('nim'),
            'nama'     => $this->request->getPost('nama'),
            'jurusan'  => $this->request->getPost('jurusan'),
            'angkatan' => $this->request->getPost('angkatan'),
            'email'    => $this->request->getPost('email'),
        ];
    }

    private function uploadFoto(): ?string
    {
        $file = $this->request->getFile('foto');

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $validated = $this->validate([
            'foto' => 'is_image[foto]|max_size[foto,2048]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]',
        ]);

        if (! $validated) {
            return null;
        }

        $name = $file->getRandomName();
        $file->move(FCPATH . 'uploads', $name);

        return $name;
    }
}
