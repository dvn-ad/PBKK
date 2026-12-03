<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function login()
    {
        if (session()->get('user')) {
            return $this->arahkanBerdasarkanRole();
        }

        return view('auth/login', ['title' => 'Masuk']);
    }

    public function attempt()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[5]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Email dan password wajib diisi dengan benar.');
        }

        $email    = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');
        $user     = $this->users->where('email', $email)->first();

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Email atau password salah. Silakan coba lagi.');
        }

        session()->set('user', [
            'id'      => (int) $user['id'],
            'name'    => $user['name'],
            'email'   => $user['email'],
            'role'    => $user['role'],
            'alamat'  => $user['alamat'],
            'telepon' => $user['telepon'],
        ]);

        $tujuan = $user['role'] === 'admin' ? '/admin' : '/';

        return redirect()->to($tujuan)->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session()->get('user')) {
            return $this->arahkanBerdasarkanRole();
        }

        return view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function store()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password'         => 'required|min_length[6]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
            'alamat'           => 'permit_empty|max_length[1000]',
            'telepon'          => 'permit_empty|max_length[25]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Pendaftaran gagal. Periksa kembali data yang Anda isi.');
        }

        $this->users->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'     => 'user',
            'alamat'   => trim((string) $this->request->getPost('alamat')) ?: null,
            'telepon'  => trim((string) $this->request->getPost('telepon')) ?: null,
        ]);

        return redirect()->to('/login')
            ->with('success', 'Akun berhasil dibuat. Silakan masuk dengan email dan password Anda.');
    }

    public function logout()
    {
        session()->remove('user');
        session()->regenerate();

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }

    protected function arahkanBerdasarkanRole()
    {
        $user = session()->get('user');

        return redirect()->to(($user['role'] ?? '') === 'admin' ? '/admin' : '/');
    }
}
