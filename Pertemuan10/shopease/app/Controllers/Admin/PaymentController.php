<?php

namespace App\Controllers\Admin;

use App\Models\OrderModel;
use App\Models\PaymentModel;

class PaymentController extends \App\Controllers\BaseController
{
    public function verify()
    {
        $paymentModel = new PaymentModel();
        $payments = $paymentModel->getPendingVerification();

        $data = [
            'title'      => 'Verifikasi Pembayaran - ShopEase',
            'payments'   => $payments,
        ];

        return view('admin/payments', $data);
    }

    public function verifyAction($paymentId)
    {
        $paymentModel = new PaymentModel();
        $orderModel = new OrderModel();

        $payment = $paymentModel->find($paymentId);
        if (!$payment) {
            return redirect()->to('/admin/payments/verify')->with('error', 'Pembayaran tidak ditemukan.');
        }

        $action = $this->request->getPost('action'); // 'approve' or 'reject'

        if ($action === 'approve') {
            $paymentModel->update($paymentId, [
                'payment_status' => 'verified',
                'verified_by'    => session()->get('user_id'),
                'verified_at'    => date('Y-m-d H:i:s'),
            ]);
            $orderModel->update($payment['order_id'], ['order_status' => 'processing']);
            return redirect()->to('/admin/payments/verify')->with('success', 'Pembayaran disetujui.');
        } elseif ($action === 'reject') {
            $paymentModel->update($paymentId, [
                'payment_status' => 'rejected',
                'verified_by'    => session()->get('user_id'),
                'verified_at'    => date('Y-m-d H:i:s'),
            ]);
            return redirect()->to('/admin/payments/verify')->with('success', 'Pembayaran ditolak.');
        }

        return redirect()->to('/admin/payments/verify')->with('error', 'Aksi tidak valid.');
    }
}
