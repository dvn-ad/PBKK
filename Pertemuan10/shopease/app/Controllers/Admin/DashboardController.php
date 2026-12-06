<?php

namespace App\Controllers\Admin;

use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends \App\Controllers\BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $productModel = new ProductModel();
        $userModel = new UserModel();

        $stats = $orderModel->getDashboardStats();
        $stats['total_products'] = $productModel->countAll();
        $stats['total_customers'] = $userModel->where('role', 'customer')->countAll();

        $data = [
            'title' => 'Dashboard Admin - ShopEase',
            'stats' => $stats,
        ];

        return view('admin/dashboard', $data);
    }
}
