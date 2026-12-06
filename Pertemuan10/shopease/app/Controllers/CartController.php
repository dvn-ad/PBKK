<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\CartItemModel;
use App\Models\ProductModel;

class CartController extends BaseController
{
    public function index()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();
        $productModel = new ProductModel();

        $userId = session()->get('user_id');
        $cartId = $cartModel->getOrCreateForUser($userId);
        $items = $cartItemModel->getItemsWithProducts($cartId);

        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $data = [
            'title' => 'Keranjang Belanja - ShopEase',
            'items' => $items,
            'total' => $total,
        ];

        return view('frontend/cart', $data);
    }

    public function add()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $productId = $this->request->getPost('product_id');
        $quantity = (int) $this->request->getPost('quantity') ?: 1;

        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product || $product['status'] !== 'active') {
            return redirect()->back()->with('error', 'Produk tidak tersedia.');
        }

        if ($product['stock'] < $quantity) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();

        $userId = session()->get('user_id');
        $cartId = $cartModel->getOrCreateForUser($userId);
        $cartItemModel->addOrUpdate($cartId, $productId, $quantity);

        return redirect()->to('/cart')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $cartId = session()->get('cart_id');
        $productId = $this->request->getPost('product_id');
        $quantity = (int) $this->request->getPost('quantity');

        $cartItemModel = new CartItemModel();

        if ($quantity <= 0) {
            $cartItemModel->remove($cartId, $productId);
        } else {
            $cartItemModel->update(
                ['cart_id' => $cartId, 'product_id' => $productId],
                ['quantity' => $quantity]
            );
        }

        return redirect()->to('/cart')->with('success', 'Keranjang diperbarui.');
    }

    public function remove()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();

        $userId = session()->get('user_id');
        $cartId = $cartModel->getOrCreateForUser($userId);
        $productId = $this->request->getPost('product_id');

        $cartItemModel->remove($cartId, $productId);

        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }
}
