<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;

class UsersController extends BaseController
{
    public function index()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $userModel = new UserModel();
        $users = $userModel->getWithRole();
        return view('admin/users', [
            'title' => 'Data Pengguna - TIKETIN',
            'users' => $users,
        ]);
    }

    public function create()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $roleModel = new RoleModel();
        return view('admin/user_form', [
            'title' => 'Tambah Pengguna - TIKETIN',
            'roles' => $roleModel->findAll(),
            'user' => null,
        ]);
    }

    public function store()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $validation = $this->validate([
            'name'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'phone'    => 'permit_empty|max_length[20]',
            'role_id'  => 'required|integer',
            'status'   => 'required|in_list[active,inactive]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $inserted = $userModel->insert([
            'role_id'   => $this->request->getPost('role_id'),
            'name'      => $this->request->getPost('name'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'phone'     => $this->request->getPost('phone'),
            'status'    => $this->request->getPost('status'),
            'created_at'=> date('Y-m-d H:i:s'),
            'updated_at'=> date('Y-m-d H:i:s'),
        ]);

        if (!$inserted) {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }

        return redirect()->to('/admin/users')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(int $id)
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $userModel = new UserModel();
        $roleModel = new RoleModel();
        $user = $userModel->find($id);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('admin/user_form', [
            'title' => 'Edit Pengguna - TIKETIN',
            'roles' => $roleModel->findAll(),
            'user' => $user,
        ]);
    }

    public function update(int $id)
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $validationRules = [
            'name'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email,id,' . $id . ']',
            'phone'    => 'permit_empty|max_length[20]',
            'role_id'  => 'required|integer',
            'status'   => 'required|in_list[active,inactive]',
        ];
        if ($this->request->getPost('password')) {
            $validationRules['password'] = 'min_length[6]';
        }
        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id'       => $id,
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'role_id'  => $this->request->getPost('role_id'),
            'status'   => $this->request->getPost('status'),
            'updated_at'=> date('Y-m-d H:i:s'),
        ];
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        if (!$userModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }
        return redirect()->to('/admin/users')->with('success', 'Pengguna diperbarui.');
    }

    public function delete(int $id)
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        $userModel = new UserModel();
        if (!$userModel->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Pengguna dihapus.');
    }

    public function toggle(int $id)
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pengguna tidak ditemukan.']);
        }
        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
        $userModel->update($id, ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')]);
        return $this->response->setJSON(['status' => 'ok', 'new_status' => $newStatus]);
    }
}
