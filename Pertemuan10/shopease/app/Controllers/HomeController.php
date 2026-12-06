<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class HomeController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();

        $data = [
            'title'       => 'Beranda - ShopEase',
            'products'    => $productModel->getActive(),
            'categories'  => $categoryModel->getActive(),
            'featured'    => $productModel->where('status', 'active')->limit(6)->findAll(),
        ];

        return view('frontend/home', $data);
    }

    public function about()
    {
        return view('frontend/about', ['title' => 'Tentang Kami - ShopEase']);
    }

    public function contact()
    {
        return view('frontend/contact', ['title' => 'Kontak - ShopEase']);
    }
}
