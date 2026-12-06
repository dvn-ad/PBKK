<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\CartItemModel;
use App\Models\ProductModel;
use App\Models\AddressModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;

class CheckoutController extends BaseController
{
    public function index()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();
        $addressModel = new AddressModel();

        $userId = session()->get('user_id');
        $cartId = $cartModel->getOrCreateForUser($userId);
        $items = $cartItemModel->getItemsWithProducts($cartId);

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja kosong.');
        }

        // Validate stock
        foreach ($items as $item) {
            if ($item['stock'] < $item['quantity']) {
                return redirect()->to('/cart')->with('error', 'Stok tidak mencukupi untuk ' . $item['name']);
            }
        }

        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $addresses = $addressModel->where('user_id', $userId)->findAll();

        $data = [
            'title'     => 'Checkout - ShopEase',
            'items'     => $items,
            'total'     => $total,
            'addresses' => $addresses,
        ];

        return view('frontend/checkout', $data);
    }

    public function process()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $cartModel = new CartModel();
            $cartItemModel = new CartItemModel();
            $productModel = new ProductModel();
            $orderModel = new OrderModel();
            $orderItemModel = new OrderItemModel();
            $paymentModel = new PaymentModel();

            $userId = session()->get('user_id');
            $cartId = $cartModel->getOrCreateForUser($userId);
            $items = $cartItemModel->getItemsWithProducts($cartId);

            if (empty($items)) {
                $db->transRollback();
                return redirect()->to('/cart')->with('error', 'Keranjang kosong.');
            }

            // Validate stock again
            foreach ($items as $item) {
                if ($item['stock'] < $item['quantity']) {
                    $db->transRollback();
                    return redirect()->to('/cart')->with('error', 'Stok tidak mencukupi untuk ' . $item['name']);
                }
            }

            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $shippingCost = 15000; // Fixed shipping cost
            $total = $subtotal + $shippingCost;

            $addressId = $this->request->getPost('address_id');
            $notes = $this->request->getPost('notes');

            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));

            $orderId = $orderModel->insert([
                'user_id'        => $userId,
                'address_id'     => $addressId ?: null,
                'order_number'   => $orderNumber,
                'subtotal'       => $subtotal,
                'shipping_cost'  => $shippingCost,
                'total'          => $total,
                'order_status'   => 'pending_payment',
                'notes'          => $notes,
            ], true);

            // Insert order items and reduce stock
            foreach ($items as $item) {
                $orderItemModel->insert([
                    'order_id'     => $orderId,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'],
                    'price'        => $item['price'],
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $item['price'] * $item['quantity'],
                ]);

                $productModel->decreaseStock($item['product_id'], $item['quantity']);
            }

            // Create payment record
            $paymentModel->insert([
                'order_id'       => $orderId,
                'method'         => 'transfer',
                'amount'         => $total,
                'proof_file'     => null,
                'payment_status' => 'unpaid',
            ]);

            // Clear cart
            $cartItemModel->where('cart_id', $cartId)->delete();

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->to('/cart')->with('error', 'Gagal membuat pesanan.');
            }

            return redirect()->to('/checkout/payment/' . $orderId)->with('success', 'Pesanan dibuat. Silakan upload bukti pembayaran.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to('/cart')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function payment($orderId)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $paymentModel = new PaymentModel();

        $order = $orderModel->find($orderId);
        if (!$order || $order['user_id'] !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = $orderItemModel->getByOrder($orderId);
        $payment = $paymentModel->getByOrder($orderId);

        $data = [
            'title'    => 'Pembayaran - ShopEase',
            'order'    => $order,
            'items'    => $items,
            'payment'  => $payment,
        ];

        return view('frontend/payment', $data);
    }

    public function uploadProof()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $orderId = $this->request->getPost('order_id');
        $orderModel = new OrderModel();
        $paymentModel = new PaymentModel();

        $order = $orderModel->find($orderId);
        if (!$order || $order['user_id'] !== session()->get('user_id')) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $proofFile = null;
        if ($this->request->getFile('proof_file')->isValid()) {
            $file = $this->request->getFile('proof_file');
            $ext = $file->getExtension();
            $newName = 'proof_' . $orderId . '_' . uniqid() . '.' . $ext;
            $file->move(WRITEPATH . 'uploads', $newName);
            $proofFile = 'uploads/' . $newName;
        }

        $paymentModel->update(
            ['order_id' => $orderId],
            [
                'proof_file'     => $proofFile,
                'payment_status' => 'submitted',
            ]
        );

        // Update order status
        $orderModel->update($orderId, ['order_status' => 'waiting_verification']);

        return redirect()->to('/orders')->with('success', 'Bukti pembayaran telah diunggah. Menunggu verifikasi admin.');
    }
}
