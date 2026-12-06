<?php

namespace App\Controllers\Admin;

use App\Models\OrderModel;
use App\Models\ShipmentModel;

class ShipmentController extends \App\Controllers\BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $shipmentModel = new ShipmentModel();

        // Get orders that are processing (payment verified) but not yet shipped
        $orders = $orderModel->where('order_status', 'processing')->findAll();

        $data = [
            'title'  => 'Manajemen Pengiriman - ShopEase',
            'orders' => $orders,
        ];

        return view('admin/shipments', $data);
    }

    public function update($orderId)
    {
        $orderModel = new OrderModel();
        $shipmentModel = new ShipmentModel();

        $order = $orderModel->find($orderId);
        if (!$order) {
            return redirect()->to('/admin/shipments')->with('error', 'Pesanan tidak ditemukan.');
        }

        $courier = $this->request->getPost('courier');
        $trackingNumber = $this->request->getPost('tracking_number');

        // Insert or update shipment
        $existing = $shipmentModel->where('order_id', $orderId)->first();
        if ($existing) {
            $shipmentModel->update($existing['id'], [
                'courier'         => $courier,
                'tracking_number' => $trackingNumber,
                'shipment_status' => 'shipped',
                'shipped_at'      => date('Y-m-d H:i:s'),
            ]);
        } else {
            $shipmentModel->insert([
                'order_id'         => $orderId,
                'courier'          => $courier,
                'tracking_number'  => $trackingNumber,
                'shipment_status'  => 'shipped',
                'shipped_at'       => date('Y-m-d H:i:s'),
            ]);
        }

        $orderModel->update($orderId, ['order_status' => 'shipped']);

        return redirect()->to('/admin/shipments')->with('success', 'Pengiriman diperbarui.');
    }
}
