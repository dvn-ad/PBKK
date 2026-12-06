<?php

namespace App\Controllers\Admin;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;

class OrderController extends \App\Controllers\BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $orders = $orderModel->getAllOrders();

        $data = [
            'title'  => 'Manajemen Pesanan - ShopEase',
            'orders' => $orders,
        ];

        return view('admin/orders', $data);
    }

    public function detail($orderId)
    {
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $paymentModel = new PaymentModel();
        $shipmentModel = new ShipmentModel();

        $order = $orderModel->find($orderId);
        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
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

        return view('admin/order_detail', $data);
    }

    public function updateStatus($orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $newStatus = $this->request->getPost('order_status');
        $orderModel->update($orderId, ['order_status' => $newStatus]);

        return redirect()->to('/admin/orders/detail/' . $orderId)->with('success', 'Status pesanan diperbarui.');
    }
}
