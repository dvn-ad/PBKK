<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------------------------------------------------------------------
// Storefront (dapat diakses tanpa login)
// ---------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('katalog', 'Home::index');
$routes->get('kategori/(:segment)', 'Home::kategori/$1');
$routes->get('produk/(:segment)', 'Home::detail/$1');

// ---------------------------------------------------------------------
// Autentikasi
// ---------------------------------------------------------------------
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('logout', 'Auth::logout');

// ---------------------------------------------------------------------
// Area user (wajib login): keranjang, checkout, invoice
// ---------------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('keranjang', 'Cart::index');
    $routes->post('keranjang/tambah', 'Cart::add');
    $routes->post('keranjang/update/(:num)', 'Cart::update/$1');
    $routes->post('keranjang/hapus/(:num)', 'Cart::remove/$1');

    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout', 'Checkout::store');
    $routes->get('checkout/konfirmasi/(:segment)', 'Checkout::konfirmasi/$1');
    $routes->post('checkout/bayar/(:segment)', 'Checkout::bayar/$1');

    $routes->get('invoice', 'Invoice::index');
    $routes->get('invoice/(:segment)', 'Invoice::detail/$1');
});

// ---------------------------------------------------------------------
// Area administrator (wajib login + role admin)
// ---------------------------------------------------------------------
$routes->group('admin', ['filter' => ['auth', 'admin']], static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    $routes->get('produk', 'Admin\Produk::index');
    $routes->get('produk/create', 'Admin\Produk::create');
    $routes->post('produk/store', 'Admin\Produk::store');
    $routes->get('produk/edit/(:num)', 'Admin\Produk::edit/$1');
    $routes->post('produk/update/(:num)', 'Admin\Produk::update/$1');
    $routes->post('produk/delete/(:num)', 'Admin\Produk::delete/$1');

    $routes->get('kategori', 'Admin\Kategori::index');
    $routes->get('kategori/create', 'Admin\Kategori::create');
    $routes->post('kategori/store', 'Admin\Kategori::store');
    $routes->get('kategori/edit/(:num)', 'Admin\Kategori::edit/$1');
    $routes->post('kategori/update/(:num)', 'Admin\Kategori::update/$1');
    $routes->post('kategori/delete/(:num)', 'Admin\Kategori::delete/$1');

    $routes->get('stok', 'Admin\Stok::index');
    $routes->post('stok/update', 'Admin\Stok::update');

    $routes->get('pesanan', 'Admin\Pesanan::index');
    $routes->get('pesanan/detail/(:num)', 'Admin\Pesanan::detail/$1');
    $routes->post('pesanan/status/(:num)', 'Admin\Pesanan::updateStatus/$1');
});
