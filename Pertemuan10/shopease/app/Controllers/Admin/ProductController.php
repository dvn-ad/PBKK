<?php

namespace App\Controllers\Admin;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends \App\Controllers\BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $products = $productModel->getWithCategory();

        $data = [
            'title'    => 'Manajemen Produk - ShopEase',
            'products' => $products,
        ];

        return view('admin/products', $data);
    }

    public function create()
    {
        $categoryModel = new CategoryModel();
        $data = [
            'title'      => 'Tambah Produk - ShopEase',
            'categories' => $categoryModel->getActive(),
        ];
        return view('admin/product_form', $data);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|integer',
            'name'        => 'required|min_length[3]|max_length[150]',
            'slug'        => 'permit_empty|max_length[150]',
            'description' => 'permit_empty',
            'price'       => 'required|decimal',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
            'status'      => 'in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $image = null;
        if ($this->request->getFile('image')->isValid()) {
            $file = $this->request->getFile('image');
            $ext = $file->getExtension();
            $newName = 'prod_' . uniqid() . '.' . $ext;
            $file->move(WRITEPATH . 'uploads', $newName);
            $image = 'uploads/' . $newName;
        }

        $slug = $this->request->getPost('slug') ?: url_title($this->request->getPost('name'), '-', true);

        $productModel = new ProductModel();
        $productModel->insert([
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'image'       => $image,
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'title'      => 'Edit Produk - ShopEase',
            'product'    => $product,
            'categories' => $categoryModel->getActive(),
        ];
        return view('admin/product_form', $data);
    }

    public function update($id)
    {
        $rules = [
            'category_id' => 'required|integer',
            'name'        => 'required|min_length[3]|max_length[150]',
            'slug'        => 'permit_empty|max_length[150]',
            'price'       => 'required|decimal',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
            'status'      => 'in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $image = $product['image'];
        if ($this->request->getFile('image')->isValid()) {
            $file = $this->request->getFile('image');
            $ext = $file->getExtension();
            $newName = 'prod_' . uniqid() . '.' . $ext;
            $file->move(WRITEPATH . 'uploads', $newName);
            $image = 'uploads/' . $newName;
        }

        $slug = $this->request->getPost('slug') ?: url_title($this->request->getPost('name'), '-', true);

        $productModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'image'       => $image,
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $productModel = new ProductModel();
        $productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
