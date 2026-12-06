# ShopEase - Online Store (CodeIgniter 4)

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

