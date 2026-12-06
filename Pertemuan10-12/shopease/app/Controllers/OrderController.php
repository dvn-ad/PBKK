<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;

class OrderController extends BaseController
{
    public function index()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $orderModel = new OrderModel();
        $orders = $orderModel->getOrdersByUser(session()->get('user_id'));

        $data = [
            'title'  => 'Riwayat Pesanan - ShopEase',
            'orders' => $orders,
        ];

        return view('frontend/orders', $data);
    }

    public function detail($orderId)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $paymentModel = new PaymentModel();
        $shipmentModel = new ShipmentModel();

        $order = $orderModel->find($orderId);
        if (!$order || $order['user_id'] !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = $orderItemModel->getByOrder($orderId);
        $payment = $paymentModel->getByOrder($orderId);
        $shipment = $shipmentModel->getByOrder($orderId);

        $data = [
            'title'    => 'Detail Pesanan - ShopEase',
            'order'    => $order,
            'items'    => $items,
            'payment'  => $payment,
            'shipment' => $shipment,
        ];

        return view('frontend/order_detail', $data);
    }
}
