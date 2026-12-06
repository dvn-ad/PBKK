<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;
use Config\Services;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login', ['title' => 'Login - TIKETIN']);
    }

    public function processLogin()
    {
        $validation = $this->validate([
            'email'    => 'required|valid_email',
            'password' => 'required',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->where('status', 'active')->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        // Ambil nama role dari tabel roles
        $roleModel = new RoleModel();
        $role = $roleModel->find($user['role_id']);
        $roleName = $role ? $role['role_name'] : 'Customer';

        $session = session();
        $session->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role_id'    => $user['role_id'],
            'role_name'  => $roleName,
        ]);

        // Redirect based on role
        $role = $roleName;
        if ($role === 'Super Admin') {
            return redirect()->to('/admin/dashboard');
        } elseif ($role === 'Event Organizer') {
            return redirect()->to('/organizer/dashboard');
        } elseif ($role === 'Ticket Officer') {
            return redirect()->to('/officer/dashboard');
        }
        return redirect()->to('/customer/dashboard');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register', ['title' => 'Registrasi - TIKETIN']);
    }

    public function processRegister()
    {
        $validation = $this->validate([
            'name'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'phone'    => 'permit_empty|max_length[20]',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $roleModel = new RoleModel();
        $roleCustomer = $roleModel->where('role_name', 'Customer')->first();
        if (!$roleCustomer) {
            return redirect()->back()->with('error', 'Role customer tidak ditemukan.');
        }

        $userModel->insert([
            'role_id'   => $roleCustomer['id'],
            'name'      => $this->request->getPost('name'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'phone'     => $this->request->getPost('phone'),
            'status'    => 'active',
            'created_at'=> date('Y-m-d H:i:s'),
            'updated_at'=> date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah logout.');
    }
}
