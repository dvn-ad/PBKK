<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends BaseController
{
    public function katalog()
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();

        $search = $this->request->getGet('search');
        $category = $this->request->getGet('category');
        $sort = $this->request->getGet('sort') ?: 'name';
        $order = $this->request->getGet('order') ?: 'asc';

        $builder = $productModel->where('status', 'active');

        if ($search) {
            $builder->like('name', $search);
        }
        if ($category) {
            $builder->where('category_id', $category);
        }

        $products = $builder->orderBy($sort, $order)
            ->findAll();

        $pager = null;

        $data = [
            'title'      => 'Katalog Produk - ShopEase',
            'products'   => $products,
            'pager'      => $pager,
            'categories' => $categoryModel->getActive(),
            'search'     => $search,
            'category'   => $category,
            'sort'       => $sort,
            'order'      => $order,
        ];

        return view('frontend/katalog', $data);
    }

    public function kategori($slug)
    {
        $categoryModel = new CategoryModel();
        $productModel = new ProductModel();

        $category = $categoryModel->where('slug', $slug)->first();
        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan');
        }

        $products = $productModel->where('category_id', $category['id'])
            ->where('status', 'active')
            ->paginate(6, 'katalog');

        $data = [
            'title'      => 'Kategori ' . $category['name'] . ' - ShopEase',
            'products'   => $products,
            'pager'      => $productModel->pager,
            'categories' => $categoryModel->getActive(),
            'currentCategory' => $category,
        ];

        return view('frontend/kategori', $data);
    }

    public function detail($slug)
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();

        $product = $productModel->where('slug', $slug)
            ->where('status', 'active')
            ->first();

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan');
        }

        $data = [
            'title'      => $product['name'] . ' - ShopEase',
            'product'    => $product,
            'categories' => $categoryModel->getActive(),
        ];

        return view('frontend/detail', $data);
    }
}
