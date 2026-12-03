<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;

class Profile extends BaseController
{
    public function index(): string
    {
        $user  = $this->user();
        $ref   = null;

        if ($user['role'] === 'mahasiswa' && ! empty($user['ref_id'])) {
            $ref = (new MahasiswaModel())->find($user['ref_id']);
        } elseif ($user['role'] === 'dosen' && ! empty($user['ref_id'])) {
            $ref = (new DosenModel())->find($user['ref_id']);
        }

        return view('profile/index', [
            'title' => 'Profil Akun',
            'user'  => $user,
            'ref'   => $ref,
        ]);
    }

    public function updatePassword()
    {
        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[6]',
            'konfirmasi'    => 'required|matches[password_baru]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model->find($this->user()['id']);

        if (! $user || ! password_verify((string) $this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        $model->update($user['id'], ['password' => $this->request->getPost('password_baru')]);

        return redirect()->to('/profil')->with('success', 'Password berhasil diperbarui.');
    }
}
