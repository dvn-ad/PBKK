# ShopEase - Pertemuan 10, 11, dan 12

Aplikasi toko online berbasis **CodeIgniter 4** dengan arsitektur **MVC**, dikembangkan sebagai praktikum mata kuliah **Web Framework**. Project ini mengimplementasikan spesifikasi sesuai dengan dokumen **HOL (Hands-On Lab)** dan **PRD (Product Requirement Document)** ShopEase.

---

## Deskripsi Project

**ShopEase** adalah aplikasi toko online yang memungkinkan pelanggan untuk menjelajahi katalog produk, menambahkan barang ke keranjang, melakukan checkout, mengunggah bukti pembayaran, dan memantau status pesanan. Sisi admin memungkinkan pengelolaan katalog produk, kategori, pesanan, verifikasi pembayaran, dan pengiriman.

### Teknologi yang Digunakan

| Komponen | Teknologi |
|----------|-----------|
| Framework | CodeIgniter 4.7.6 |
| Bahasa | PHP 8+ |
| Database | MySQL / MariaDB (db_shopease) |
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript |
| Icon | Bootstrap Icons |
| Web Server | PHP Built-in Server (`spark serve`) |
| Sesi | CodeIgniter Session (FileHandler) |

---

## Rancangan Database

Database: **`db_shopease`**

Tabel utama:

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Pengguna (admin, customer, operator) |
| `categories` | Kategori produk |
| `products` | Produk dengan relasi ke kategori |
| `carts` | Keranjang belanja per user |
| `cart_items` | Item dalam keranjang |
| `addresses` | Alamat pengiriman pelanggan |
| `orders` | Header pesanan |
| `order_items` | Item pesanan (snapshot harga) |
| `payments` | Pembayaran dan bukti transfer |
| `shipments` | Pengiriman dan nomor resi |

### Status Pesanan
`pending_payment` → `waiting_verification` → `processing` → `shipped` → `completed` / `cancelled`

### Status Pembayaran
`unpaid` → `submitted` → `verified` / `rejected`

---

## Role dan Akses (RBAC)

| Role | Akses |
|------|-------|
| **Customer** | Lihat katalog, keranjang, checkout, upload bukti bayar, lihat pesanan sendiri |
| **Administrator** | CRUD kategori & produk, verifikasi pembayaran, lihat semua pesanan, dashboard & laporan |
| **Operator** | Perbarui status pemrosesan & pengiriman pesanan |

---

## Fitur Utama

### Customer (Frontend)
- Registrasi, login, logout
- Katalog produk dengan pencarian, filter kategori, sorting, pagination
- Detail produk dengan stok
- Keranjang belanja (tambah, ubah kuantitas, hapus)
- Checkout dengan pilihan alamat
- Upload bukti pembayaran (manual transfer)
- Riwayat dan detail pesanan
- Pelacakan status pengiriman

### Admin / Operator (Backend)
- Dashboard dengan statistik (total pesanan, pending, processing, completed, total penjualan)
- CRUD kategori produk
- CRUD produk dengan upload gambar
- Manajemen pesanan (update status)
- Verifikasi pembayaran (setujui/tolak bukti transfer)
- Manajemen pengiriman (kurir & nomor resi)

---

## Penjelasan Kode

### Model

Contoh implementasi `ProductModel.php` untuk mengelola data produk dengan validasi dan relasi ke kategori:

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'category_id' => 'required|integer|is_not_unique[categories.id]',
        'name'        => 'required|min_length[3]|max_length[150]',
        'slug'        => 'permit_empty|max_length[150]',
        'description' => 'permit_empty',
        'price'       => 'required|decimal',
        'stock'       => 'required|integer|greater_than_equal_to[0]',
        'image'       => 'permit_empty|max_length[255]',
        'status'      => 'in_list[active,inactive]',
    ];

    public function getActive(): array
    {
        return $this->where('status', 'active')->findAll();
    }

    public function getWithCategory()
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->findAll();
    }

    public function decreaseStock(int $productId, int $quantity): bool
    {
        $product = $this->find($productId);
        if (!$product || $product['stock'] < $quantity) {
            return false;
        }
        return $this->update($productId, ['stock' => $product['stock'] - $quantity]);
    }
}
```

Model lain yang tersimpan di `app/Models/` antara lain:
- `UserModel.php` - mengelola data pengguna dengan role admin, customer, operator
- `CategoryModel.php` - mengelola kategori produk
- `CartModel.php` dan `CartItemModel.php` - mengelola keranjang belanja
- `AddressModel.php` - mengelola alamat pengiriman
- `OrderModel.php` - mengelola header pesanan dan statistik dashboard
- `OrderItemModel.php` - menyimpan snapshot harga produk pada saat transaksi
- `PaymentModel.php` - mengelola bukti pembayaran dan status verifikasi
- `ShipmentModel.php` - mengelola data pengiriman dan nomor resi

### Controller

Contoh implementasi `ProductController.php` untuk halaman katalog produk dengan pencarian, filter kategori, dan pagination:

```php
<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends BaseController
{
    public function katalog()
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();

        $search = $this->request->getGet('search');
        $category = $this->request->getGet('category');
        $sort = $this->request->getGet('sort') ?: 'name';
        $order = $this->request->getGet('order') ?: 'asc';

        $builder = $productModel->where('status', 'active');

        if ($search) {
            $builder->like('name', $search);
        }
        if ($category) {
            $builder->where('category_id', $category);
        }

        $products = $builder->orderBy($sort, $order)
            ->findAll();

        $data = [
            'title'      => 'Katalog Produk - ShopEase',
            'products'   => $products,
            'categories' => $categoryModel->getActive(),
            'search'     => $search,
            'category'   => $category,
            'sort'       => $sort,
            'order'      => $order,
        ];

        return view('frontend/katalog', $data);
    }
}
```

Contoh implementasi `CheckoutController.php` untuk proses checkout dengan transaksi database:

```php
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

            $shippingCost = 15000;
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

            $paymentModel->insert([
                'order_id'       => $orderId,
                'method'         => 'transfer',
                'amount'         => $total,
                'proof_file'     => null,
                'payment_status' => 'unpaid',
            ]);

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
}
```

Controller admin tersimpan di `app/Controllers/Admin/` antara lain:
- `DashboardController.php` - menampilkan statistik dashboard
- `ProductController.php` - CRUD produk dengan upload gambar
- `CategoryController.php` - CRUD kategori
- `OrderController.php` - manajemen pesanan dan update status
- `PaymentController.php` - verifikasi pembayaran (setujui/tolak)
- `ShipmentController.php` - manajemen pengiriman dan nomor resi
- `AuthController.php` - login dan logout admin

### View

Contoh implementasi `frontend/katalog.php` menggunakan Bootstrap 5:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Katalog Produk</h3>

<div class="row mb-3">
    <div class="col-md-4">
        <form method="GET" action="/katalog" class="d-flex">
            <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="<?= esc($search ?? '') ?>">
            <button class="btn btn-primary ms-2" type="submit">Cari</button>
        </form>
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($category ?? null) == $cat['id'] ? 'selected' : '' ?>>
                    <?= esc($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="hidden" name="search" value="<?= esc($search ?? '') ?>">
    </div>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
    <?php foreach ($products as $product): ?>
        <div class="col">
            <div class="card product-card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?= esc($product['name']) ?></h5>
                    <p class="fw-bold text-primary mb-2">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                    <a href="/produk/<?= esc($product['slug']) ?>" class="btn btn-primary mt-2 w-100">Detail</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
```

### Routes

Konfigurasi routing di `app/Config/Routes.php` dengan group route untuk area admin:

```php
<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'HomeController::index');
$routes->get('/katalog', 'ProductController::katalog');
$routes->get('/produk/(:segment)', 'ProductController::detail/$1');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::loginPost');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::registerPost');
$routes->get('/logout', 'AuthController::logout');

$routes->get('/cart', 'CartController::index');
$routes->post('/cart/add', 'CartController::add');
$routes->get('/checkout', 'CheckoutController::index');
$routes->post('/checkout', 'CheckoutController::process');

$routes->get('/orders', 'OrderController::index');
$routes->get('/orders/detail/(:num)', 'OrderController::detail/$1');

$routes->group('admin', ['filter' => 'role:admin,operator'], function ($routes) {
    $routes->get('', 'Admin\DashboardController::index');
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('payments/verify', 'Admin\PaymentController::verify');
    $routes->get('shipments', 'Admin\ShipmentController::index');
});
```

### Filter

`AuthFilter.php` untuk memeriksa apakah pengguna sudah login:

```php
<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do
    }
}
```

`RoleFilter.php` untuk membatasi akses berdasarkan role pengguna:

```php
<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = session()->get('user_role');
        $allowedRoles = is_array($arguments) ? $arguments : (array) $arguments;

        if (! in_array($userRole, $allowedRoles)) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do
    }
}
```

Filter terdaftar di `app/Config/Filters.php`:

```php
public array $aliases = [
    'auth' => AuthFilter::class,
    'role' => RoleFilter::class,
];

public array $filters = [
    'auth' => ['before' => ['cart/*', 'checkout/*', 'orders/*', 'profile/*']],
];
```

### Skema Database (SQL)

Tabel utama dalam database `db_shopease`:

```sql
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','customer','operator') DEFAULT 'customer',
    phone VARCHAR(20),
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150),
    description TEXT,
    price DECIMAL(12,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    subtotal DECIMAL(12,2) NOT NULL,
    shipping_cost DECIMAL(12,2) DEFAULT 0,
    total DECIMAL(12,2) NOT NULL,
    order_status VARCHAR(30) DEFAULT 'pending_payment',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    method VARCHAR(50) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    proof_file VARCHAR(255),
    payment_status ENUM('unpaid','submitted','verified','rejected') DEFAULT 'unpaid',
    verified_by INT UNSIGNED,
    verified_at DATETIME,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE shipments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    courier VARCHAR(100),
    tracking_number VARCHAR(100),
    shipment_status VARCHAR(50),
    shipped_at DATETIME,
    delivered_at DATETIME,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE
);
```

---

## Tampilan Aplikasi (Screenshot)

### Frontend - Customer

**Beranda (Homepage)**
![Homepage](shopease/screenshots/home.png)

**Katalog Produk**
![Katalog](shopease/screenshots/katalog.png)

**Detail Produk**
![Detail Produk](shopease/screenshots/detail.png)

**Login & Registrasi**
![Login](shopease/screenshots/login.png) ![Register](shopease/screenshots/register.png)

**Keranjang Belanja**
![Keranjang](shopease/screenshots/cart.png)

**Checkout**
![Checkout](shopease/screenshots/checkout.png)

---

### Backend - Admin

**Admin Login**
![Admin Login](shopease/screenshots/admin_login.png)

**Dashboard Admin**
![Admin Dashboard](shopease/screenshots/admin_dashboard.png)

**Manajemen Produk**
![Admin Products](shopease/screenshots/admin_products.png)

**Manajemen Kategori**
![Admin Categories](shopease/screenshots/admin_categories.png)

**Manajemen Pesanan**
![Admin Orders](shopease/screenshots/admin_orders.png)

**Verifikasi Pembayaran**
![Admin Payments](shopease/screenshots/admin_payments.png)

**Pengiriman**
![Admin Shipments](shopease/screenshots/admin_shipments.png)

---

## Instalasi dan Menjalankan

### Persyaratan
- PHP 8+
- Composer
- MySQL / MariaDB
- Web server (Apache/Nginx) atau PHP built-in server
- Ekstensi PHP: `intl`, `mysqli`, `curl`

### Langkah Instalasi

1. **Clone/Extract project**
   ```bash
   cd shopease
   ```

2. **Konfigurasi environment**
   Salin `env` menjadi `.env` dan sesuaikan koneksi database:
   ```env
   database.default.hostname = 127.0.0.1
   database.default.database = db_shopease
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

3. **Buat database**
   ```sql
   CREATE DATABASE db_shopease;
   ```

4. **Jalankan migration dan seeder**
   ```bash
   php spark migrate
   php spark db:seed ShopEaseSeeder
   ```

5. **Jalankan server**
   ```bash
   php spark serve
   ```
   Akses: `http://localhost:8080`

### Akun Default (Seed Data)

| Role | Email | Password |
|------|-------|----------|
| Administrator | admin@shopease.id | admin123 |
| Customer | customer@shopease.id | customer123 |

---

## Struktur Folder

```
shopease/
├── app/
│   ├── Config/
│   │   ├── Routes.php
│   │   └── Filters.php
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   └── OrderController.php
│   ├── Controllers/Admin/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── OrderController.php
│   │   ├── PaymentController.php
│   │   └── ShipmentController.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── CategoryModel.php
│   │   ├── ProductModel.php
│   │   ├── CartModel.php
│   │   ├── CartItemModel.php
│   │   ├── AddressModel.php
│   │   ├── OrderModel.php
│   │   ├── OrderItemModel.php
│   │   ├── PaymentModel.php
│   │   └── ShipmentModel.php
│   ├── Filters/
│   │   ├── AuthFilter.php
│   │   └── RoleFilter.php
│   └── Views/
│       ├── layouts/
│       │   ├── main.php
│       │   └── admin_main.php
│       ├── frontend/
│       ├── auth/
│       └── admin/
├── public/
├── shopease/screenshots/
├── writable/
│   └── uploads/          # Bukti pembayaran & gambar produk
└── .env
```

