<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;

class EventCategoryController extends BaseController
{
    public function index()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $model = new EventCategoryModel();
        $categories = $model->findAll();
        return view('admin/event_categories', [
            'title' => 'Kategori Acara - TIKETIN',
            'categories' => $categories,
        ]);
    }

    public function store()
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $validation = $this->validate([
            'category_name' => 'required|max_length[100]|is_unique[event_categories.category_name]',
            'description'   => 'permit_empty|max_length[255]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new EventCategoryModel();
        $model->insert([
            'category_name' => $this->request->getPost('category_name'),
            'description'   => $this->request->getPost('description'),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/event-categories')->with('success', 'Kategori acara ditambahkan.');
    }

    public function update(int $id)
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $model = new EventCategoryModel();
        $category = $model->find($id);
        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $validation = $this->validate([
            'category_name' => 'required|max_length[100]|is_unique[event_categories.category_name,id,' . $id . ']',
            'description'   => 'permit_empty|max_length[255]',
        ]);
        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updated = $model->update($id, [
            'id'            => $id,
            'category_name' => $this->request->getPost('category_name'),
            'description'   => $this->request->getPost('description'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
        if (!$updated) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('/admin/event-categories')->with('success', 'Kategori acara diperbarui.');
    }

    public function delete(int $id)
    {
        if (session()->get('role_name') !== 'Super Admin') {
            return redirect()->to('/dashboard');
        }
        $model = new EventCategoryModel();
        $model->delete($id);
        return redirect()->to('/admin/event-categories')->with('success', 'Kategori acara dihapus.');
    }
}
