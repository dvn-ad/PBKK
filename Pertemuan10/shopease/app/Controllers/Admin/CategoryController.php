<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;

class CategoryController extends \App\Controllers\BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->findAll();

        $data = [
            'title'       => 'Manajemen Kategori - ShopEase',
            'categories'  => $categories,
        ];

        return view('admin/categories', $data);
    }

    public function create()
    {
        return view('admin/category_form', ['title' => 'Tambah Kategori - ShopEase']);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]|is_unique[categories.name]',
            'slug'        => 'required|min_length[3]|max_length[120]|is_unique[categories.slug]',
            'description' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $categoryModel->insert([
            'name'        => $this->request->getPost('name'),
            'slug'        => $this->request->getPost('slug'),
            'description' => $this->request->getPost('description'),
            'is_active'   => 1,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $categoryModel = new CategoryModel();
        $category = $categoryModel->find($id);

        if (!$category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/category_form', [
            'title'      => 'Edit Kategori - ShopEase',
            'category'   => $category,
        ]);
    }

    public function update($id)
    {
        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'slug'  => 'required|min_length[3]|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $categoryModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'slug'        => $this->request->getPost('slug'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $categoryModel = new CategoryModel();
        $categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
