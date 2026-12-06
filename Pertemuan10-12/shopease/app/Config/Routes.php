<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Frontend / Customer
$routes->get('/', 'HomeController::index');
$routes->get('/about', 'HomeController::about');
$routes->get('/contact', 'HomeController::contact');

// Katalog produk
$routes->get('/katalog', 'ProductController::katalog');
$routes->get('/kategori/(:segment)', 'ProductController::kategori/$1');
$routes->get('/produk/(:segment)', 'ProductController::detail/$1');

// Autentikasi
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::loginPost');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::registerPost');
$routes->get('/logout', 'AuthController::logout');

// Keranjang belanja
$routes->get('/cart', 'CartController::index');
$routes->post('/cart/add', 'CartController::add');
$routes->post('/cart/update', 'CartController::update');
$routes->post('/cart/remove', 'CartController::remove');

// Checkout
$routes->get('/checkout', 'CheckoutController::index');
$routes->post('/checkout', 'CheckoutController::process');
$routes->get('/checkout/payment/(:num)', 'CheckoutController::payment/$1');
$routes->post('/checkout/payment/upload', 'CheckoutController::uploadProof');

// Riwayat pesanan
$routes->get('/orders', 'OrderController::index');
$routes->get('/orders/detail/(:num)', 'OrderController::detail/$1');

// Admin area
$routes->group('admin', ['filter' => 'role:admin,operator'], function ($routes) {
    $routes->get('', 'Admin\DashboardController::index');
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products', 'Admin\ProductController::store');
    $routes->get('products/edit/(:num)', 'Admin\ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'Admin\ProductController::delete/$1');
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories', 'Admin\CategoryController::store');
    $routes->get('categories/edit/(:num)', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\CategoryController::delete/$1');
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/detail/(:num)', 'Admin\OrderController::detail/$1');
    $routes->post('orders/update-status/(:num)', 'Admin\OrderController::updateStatus/$1');
    $routes->get('payments/verify', 'Admin\PaymentController::verify');
    $routes->post('payments/verify/(:num)', 'Admin\PaymentController::verifyAction/$1');
    $routes->get('shipments', 'Admin\ShipmentController::index');
    $routes->post('shipments/update/(:num)', 'Admin\ShipmentController::update/$1');
});

// Admin login (separate, no role filter needed since it's the login)
$routes->get('/admin/login', 'Admin\AuthController::login');
$routes->post('/admin/login', 'Admin\AuthController::loginPost');
$routes->get('/admin/logout', 'Admin\AuthController::logout');
