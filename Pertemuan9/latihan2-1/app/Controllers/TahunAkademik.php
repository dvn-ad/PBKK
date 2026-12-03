<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\TahunAkademikModel;

class TahunAkademik extends BaseController
{
    public function index(): string
    {
        $model = new TahunAkademikModel();
        $q     = trim((string) $this->request->getGet('q'));

        if ($q !== '') {
            $model->groupStart()
                ->like('tahun', $q)
                ->orLike('semester', $q)
                ->orLike('status', $q)
                ->groupEnd();
        }

        return view('tahun_akademik/index', [
            'title'         => 'Data Tahun Akademik',
            'q'             => $q,
            'tahunAkademik' => $model->orderBy('tahun', 'DESC')->orderBy('semester', 'DESC')->paginate(10),
            'pager'         => $model->pager,
        ]);
    }

    public function create(): string
    {
        return view('tahun_akademik/form', [
            'title' => 'Tambah Tahun Akademik',
            'row'   => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'tahun'    => 'required|regex_match[/^\d{4}\/\d{4}$/]',
            'semester' => 'required|in_list[Ganjil,Genap]',
            'status'   => 'required|in_list[aktif,tidak_aktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model    = new TahunAkademikModel();
        $tahun    = trim((string) $this->request->getPost('tahun'));
        $semester = (string) $this->request->getPost('semester');

        if ($model->where('tahun', $tahun)->where('semester', $semester)->first()) {
            return redirect()->back()->withInput()->with('errors', ['tahun' => 'Tahun akademik dan semester tersebut sudah ada.']);
        }

        $model->insert([
            'tahun'    => $tahun,
            'semester' => $semester,
            'status'   => $this->request->getPost('status'),
        ]);

        if ($this->request->getPost('status') === 'aktif') {
            $newId = $model->getInsertID();
            db_connect()->table('tahun_akademik')->where('id !=', $newId)->update(['status' => 'tidak_aktif']);
        }

        return redirect()->to('/tahun-akademik')->with('success', 'Data tahun akademik berhasil ditambahkan.');
    }

    public function edit($id): string
    {
        return view('tahun_akademik/form', [
            'title' => 'Edit Tahun Akademik',
            'row'   => $this->findOrFail(new TahunAkademikModel(), $id),
        ]);
    }

    public function update($id)
    {
        $model = new TahunAkademikModel();
        $this->findOrFail($model, $id);

        $rules = [
            'tahun'    => 'required|regex_match[/^\d{4}\/\d{4}$/]',
            'semester' => 'required|in_list[Ganjil,Genap]',
            'status'   => 'required|in_list[aktif,tidak_aktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tahun    = trim((string) $this->request->getPost('tahun'));
        $semester = (string) $this->request->getPost('semester');

        $duplikat = $model->where('tahun', $tahun)
            ->where('semester', $semester)
            ->where('id !=', $id)
            ->first();

        if ($duplikat) {
            return redirect()->back()->withInput()->with('errors', ['tahun' => 'Tahun akademik dan semester tersebut sudah ada.']);
        }

        $model->update($id, [
            'tahun'    => $tahun,
            'semester' => $semester,
            'status'   => $this->request->getPost('status'),
        ]);

        if ($this->request->getPost('status') === 'aktif') {
            db_connect()->table('tahun_akademik')->where('id !=', $id)->update(['status' => 'tidak_aktif']);
        }

        return redirect()->to('/tahun-akademik')->with('success', 'Data tahun akademik berhasil diperbarui.');
    }

    public function aktifkan($id)
    {
        $model = new TahunAkademikModel();
        $this->findOrFail($model, $id);

        db_connect()->table('tahun_akademik')->where('id !=', $id)->update(['status' => 'tidak_aktif']);
        $model->update($id, ['status' => 'aktif']);

        return redirect()->to('/tahun-akademik')->with('success', 'Tahun akademik berhasil diaktifkan.');
    }

    public function delete($id)
    {
        $model = new TahunAkademikModel();
        $row   = $this->findOrFail($model, $id);

        if ($row['status'] === 'aktif') {
            return redirect()->to('/tahun-akademik')->with('error', 'Tahun akademik yang sedang aktif tidak dapat dihapus.');
        }

        $dipakai = (new KrsModel())->where('tahun_akademik_id', $id)->countAllResults();

        if ($dipakai > 0) {
            return redirect()->to('/tahun-akademik')->with('error', 'Tahun akademik tidak dapat dihapus karena sudah dipakai pada ' . $dipakai . ' KRS.');
        }

        $model->delete($id);

        return redirect()->to('/tahun-akademik')->with('success', 'Data tahun akademik berhasil dihapus.');
    }
}
