# TIKETIN — Online Ticket Booking & Management System

Aplikasi web pemesanan dan pengelolaan tiket berbasis **CodeIgniter 4**, **PHP 8.2+**, **MySQL/MariaDB**, dan **Bootstrap 5**. Proyek ini dibuat sebagai implementasi dari *Product Requirements Document (PRD) Aplikasi TIKETIN* dan disusun sebagai laporan tugas.

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%2FMariaDB-8-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)

---

## Daftar Isi

1. [Latar Belakang & Tujuan](#1-latar-belakang--tujuan)
2. [Ruang Lingkup & Hak Akses](#2-ruang-lingkup--hak-akses)
3. [Arsitektur & Teknologi](#3-arsitektur--teknologi)
4. [Struktur Folder](#4-struktur-folder)
5. [Perancangan Database](#5-perancangan-database)
6. [Alur Bisnis](#6-alur-bisnis)
7. [Fitur & Screenshot Implementasi](#7-fitur--screenshot-implementasi)
8. [Kesesuaian dengan PRD](#8-kesesuaian-dengan-prd)
9. [Cara Menjalankan Aplikasi](#9-cara-menjalankan-aplikasi)
10. [Akun Demo](#10-akun-demo)
11. [Pengujian](#11-pengujian)
12. [Keamanan](#12-keamanan)
13. [Keterbatasan & Rekomendasi](#13-keterbatasan--rekomendasi)
14. [Kesimpulan](#14-kesimpulan)

---

## 1. Latar Belakang & Tujuan

Pemesanan tiket secara konvensional memiliki kendala berupa proses transaksi manual, keterbatasan informasi ketersediaan tiket, kesulitan pengelolaan data pemesanan, dan validasi tiket yang memakan waktu. **TIKETIN** dikembangkan sebagai platform web untuk membantu pelanggan mencari acara, memesan tiket, melakukan pembayaran, memperoleh e-ticket, serta membantu penyelenggara mengelola acara dan transaksi.

Tujuan implementasi:

- Menyediakan katalog acara dan informasi ketersediaan tiket secara online.
- Mengotomatisasi pemesanan, reservasi stok, pembayaran, dan penerbitan e-ticket.
- Menyediakan validasi tiket berbasis QR Code untuk mencegah tiket ganda.
- Menyediakan dashboard dan laporan penjualan/kehadiran bagi pengelola.
- Menerapkan RBAC, transaksi database, dan pengamanan stok agar tidak terjadi *overselling*.

---

## 2. Ruang Lingkup & Hak Akses

### 2.1 Role Pengguna

| Role | Tanggung Jawab |
|---|---|
| **Super Admin** | Akses penuh: pengguna, acara, kategori, tiket, pembayaran, laporan |
| **Event Organizer** | Mengelola acara dan kategori tiket miliknya sendiri |
| **Ticket Officer** | Memindai QR Code, memvalidasi tiket, melihat riwayat check-in |
| **Customer** | Mencari acara, memesan, membayar, mengunduh e-ticket, melihat riwayat |

### 2.2 Matriks Hak Akses

| Fitur | Super Admin | Organizer | Officer | Customer |
|---|:---:|:---:|:---:|:---:|
| Dashboard | ✅ | ✅ | ✅ | ✅ |
| Kelola pengguna | ✅ | — | — | — |
| Kelola acara | ✅ | ✅ (miliknya) | — | — |
| Kelola tiket | ✅ | ✅ (miliknya) | — | — |
| Pemesanan | ✅ | — | — | ✅ |
| Verifikasi pembayaran | ✅ | — | — | — |
| Validasi QR | ✅ | ✅ | ✅ | — |
| Laporan | ✅ | ✅ (miliknya) | Riwayat | Riwayat sendiri |

Otorisasi diterapkan melalui filter `auth` dan `role` pada `app/Config/Routes.php`, ditambah pengecekan kepemilikan data di controller.

---

## 3. Arsitektur & Teknologi

### 3.1 Arsitektur

```
Client (Browser)
   │  HTML5, CSS3, JavaScript, Bootstrap 5
   ▼
Presentation Layer — CodeIgniter Views
   ▼
Application Layer — Controllers → Services → Models
   │  Auth & Role Filter, CSRF, Server-side Validation
   ▼
Data Layer — MySQL / MariaDB (17 migrasi, 13 tabel utama)
   │
   ├── Dompdf            → PDF e-ticket
   ├── BaconQrCode       → QR Code asli
   └── Webhook Payment   → simulasi payment gateway
```

Pola yang digunakan adalah **MVC + Service Layer**. Controller menangani request/response, Service menangani logika bisnis (booking, stok, pembayaran, tiket, QR, laporan), dan Model menangani akses data.

### 3.2 Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | CodeIgniter 4.7.6 |
| Bahasa | PHP 8.2+ |
| Database | MySQL 8 / MariaDB |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5.3 |
| Icon | Bootstrap Icons |
| QR Code | `bacon/bacon-qr-code` |
| PDF | `dompdf/dompdf` 3.1 |
| Testing | PHPUnit 10.5 |
| Version Control | Git |

### 3.3 Statistik Proyek

| Komponen | Jumlah |
|---|---|
| Controller | 14 |
| Model | 13 |
| Service | 5 |
| Migrasi | 17 |
| Seeder | 3 (Roles, Users, Demo) |
| View | 37 file |
| Baris kode `app/` | ± 11.000 baris |

---

## 4. Struktur Folder

```
Ticketin/
├── app/
│   ├── Commands/                # booking:expire
│   ├── Config/                  # Routes, Filters, Security, App, dll.
│   ├── Controllers/             # Auth, Event, Ticket, Booking, Payment, dll.
│   ├── Database/
│   │   ├── Migrations/          # 17 migrasi skema
│   │   └── Seeds/               # RolesSeeder, UsersSeeder, DemoSeeder
│   ├── Filters/                 # AuthFilter, RoleFilter
│   ├── Models/                  # 13 model
│   ├── Services/                # Booking, Payment, Ticket, QRCode, Report
│   └── Views/
│       ├── admin/               # Dashboard & CRUD admin
│       ├── auth/                # Login & register
│       ├── bookings/            # Form, detail, riwayat
│       ├── customer/            # Dashboard customer
│       ├── etickets/            # Tiket saya + template PDF
│       ├── events/              # Katalog & detail acara
│       ├── layouts/             # Layout utama Bootstrap 5
│       ├── officer/             # Dashboard, scan, riwayat
│       ├── organizer/           # Dashboard organizer
│       ├── payments/            # Halaman pembayaran
│       └── reports/             # Laporan penjualan/peserta/kehadiran
├── public/
│   ├── index.php
│   └── uploads/posters/         # Poster acara (dilindungi .htaccess)
├── writable/
│   ├── logs/
│   ├── session/
│   └── uploads/
├── docs/screenshots/            # Screenshot implementasi
├── tests/
├── composer.json
├── spark
└── README.md
```

---

## 5. Perancangan Database

Database menggunakan pendekatan relasional dengan **13 tabel utama**, foreign key, unique index, dan soft delete pada data master.

### 5.1 ERD

```mermaid
erDiagram
    ROLES ||--o{ USERS : "role_id"
    USERS ||--o{ EVENTS : "organizer_id"
    EVENT_CATEGORIES ||--o{ EVENTS : "category_id"
    EVENTS ||--o{ TICKET_CATEGORIES : "event_id"
    USERS ||--o{ BOOKINGS : "user_id"
    EVENTS ||--o{ BOOKINGS : "event_id"
    BOOKINGS ||--o{ BOOKING_ITEMS : "booking_id"
    TICKET_CATEGORIES ||--o{ BOOKING_ITEMS : "ticket_category_id"
    BOOKINGS ||--o{ PAYMENTS : "booking_id"
    PAYMENTS ||--o{ PAYMENT_LOGS : "payment_id"
    BOOKING_ITEMS ||--o{ E_TICKETS : "booking_item_id"
    E_TICKETS ||--o{ CHECK_INS : "e_ticket_id"
    USERS ||--o{ CHECK_INS : "officer_id"
    USERS ||--o{ ACTIVITY_LOGS : "user_id"
    EVENTS ||--o{ EVENT_OFFICERS : "event_id"
    USERS ||--o{ EVENT_OFFICERS : "officer_id"
```

### 5.2 Tabel Utama

| No | Tabel | Fungsi |
|---:|---|---|
| 1 | `roles` | Jenis hak akses |
| 2 | `users` | Data pengguna |
| 3 | `event_categories` | Kategori acara |
| 4 | `events` | Data acara |
| 5 | `ticket_categories` | Kategori tiket, harga, kuota, stok |
| 6 | `bookings` | Transaksi pemesanan |
| 7 | `booking_items` | Detail tiket + data peserta |
| 8 | `payments` | Informasi pembayaran |
| 9 | `payment_logs` | Riwayat callback/webhook pembayaran |
| 10 | `e_tickets` | Tiket elektronik + QR token |
| 11 | `check_ins` | Data validasi/check-in |
| 12 | `activity_logs` | Riwayat aktivitas |
| 13 | `event_officers` | Relasi petugas dengan acara |

### 5.3 Aturan Integritas & Stok

- Foreign key menjaga relasi antar tabel.
- Unique index pada `email`, `booking_code`, `ticket_code`, `qr_token`, `payment_reference`, dan `check_ins.e_ticket_id`.
- Harga disimpan sebagai *snapshot* pada `booking_items.unit_price`.
- Stok dihitung: `Available = Quota − Reserved Qty − Sold Qty`.
- Reservasi stok dilakukan di dalam transaksi database dengan `SELECT ... FOR UPDATE`.
- Saat pembayaran sukses, stok berpindah dari `reserved_qty` ke `sold_qty` secara atomik.
- Booking yang kedaluwarsa melepas stok dan berubah menjadi `Expired`.

---

## 6. Alur Bisnis

```mermaid
flowchart TD
    A[Organizer/Admin membuat acara] --> B[Menentukan kategori & kuota tiket]
    B --> C[Acara dipublikasikan]
    C --> D[Customer memilih acara & tiket]
    D --> E{Stok tersedia?}
    E -- Tidak --> F[Tampilkan stok habis]
    E -- Ya --> G[Isi data peserta]
    G --> H[Buat booking + reservasi stok]
    H --> I[Batas pembayaran 15 menit]
    I --> J[Customer mengajukan pembayaran]
    J --> K{Verifikasi pembayaran}
    K -- Ditolak / kedaluwarsa --> L[Booking Expired, stok dilepas]
    K -- Lunas --> M[Booking Paid]
    M --> N[Generate e-ticket + QR Code]
    N --> O[Customer unduh PDF]
    O --> P[Officer scan QR saat check-in]
    P --> Q{Valid & belum digunakan?}
    Q -- Tidak --> R[Tolak tiket]
    Q -- Ya --> S[Tiket Used + catat check-in]
    S --> T[Laporan penjualan & kehadiran]
```

Alur yang diimplementasikan:

1. **Booking** (`POST /customer/bookings`) → `BookingService::createBooking()` membuat booking, item, payment Pending, dan mereservasi stok dalam satu transaksi.
2. **Pembayaran** → customer mengajukan metode pembayaran; admin memverifikasi manual atau payment gateway mengirim webhook.
3. **Verifikasi** → `PaymentService::finalize()` mengubah status, memindahkan stok ke `sold`, dan memanggil `TicketService::generateETickets()`.
4. **E-Ticket** → setiap kuantitas tiket menghasilkan satu `e_tickets` dengan `ticket_code` dan `qr_token` acak.
5. **Check-in** → `ValidationController::verify()` mengunci baris tiket, mengecek status booking Paid, menandai tiket `Used`, dan mencatat `check_ins`.
6. **Expiry** → perintah `php spark booking:expire` membatalkan booking Pending yang melewati batas waktu dan melepas stok.

---

## 7. Fitur & Screenshot Implementasi

### 7.1 Autentikasi & Registrasi

Fitur: registrasi customer, login email/password, logout, hashing password (`password_hash`), session, dan redirect dashboard sesuai role.

<p align="center">
  <img src="docs/screenshots/01-login.png" alt="Halaman Login" width="820">
</p>

<p align="center"><em>Gambar 1 — Halaman login TIKETIN.</em></p>

<p align="center">
  <img src="docs/screenshots/02-register.png" alt="Halaman Registrasi" width="820">
</p>

<p align="center"><em>Gambar 2 — Halaman registrasi akun customer.</em></p>

---

### 7.2 Katalog Acara (Customer Portal)

Fitur: homepage dengan hero section, daftar acara terpublikasi, poster acara, kategori tiket, harga, detail acara, jadwal, lokasi, dan ketersediaan stok.

<p align="center">
  <img src="docs/screenshots/03-home.png" alt="Homepage" width="900">
</p>

<p align="center"><em>Gambar 3 — Homepage dengan daftar acara populer.</em></p>

<p align="center">
  <img src="docs/screenshots/04-events.png" alt="Daftar Acara" width="900">
</p>

<p align="center"><em>Gambar 4 — Halaman katalog acara.</em></p>

<p align="center">
  <img src="docs/screenshots/05-event-detail.png" alt="Detail Acara" width="900">
</p>

<p align="center"><em>Gambar 5 — Detail acara: jadwal, lokasi, kategori, harga, dan sisa tiket.</em></p>

---

### 7.3 Dashboard Customer, Booking, dan Pembayaran

Fitur: statistik pemesanan, form pemesanan (data peserta, jumlah tiket), perhitungan total otomatis + biaya admin, nomor booking unik, batas pembayaran 15 menit, riwayat, dan pengajuan pembayaran.

<p align="center">
  <img src="docs/screenshots/06-customer-dashboard.png" alt="Dashboard Customer" width="900">
</p>

<p align="center"><em>Gambar 6 — Dashboard customer dengan statistik dan transaksi terbaru.</em></p>

<p align="center">
  <img src="docs/screenshots/09-booking-form.png" alt="Form Booking" width="900">
</p>

<p align="center"><em>Gambar 7 — Form pemesanan tiket dan data peserta.</em></p>

<p align="center">
  <img src="docs/screenshots/10-payment.png" alt="Halaman Pembayaran" width="900">
</p>

<p align="center"><em>Gambar 8 — Halaman pembayaran; nominal dikunci sesuai total booking.</em></p>

<p align="center">
  <img src="docs/screenshots/08-booking-history.png" alt="Riwayat Booking" width="900">
</p>

<p align="center"><em>Gambar 9 — Riwayat pemesanan customer.</em></p>

---

### 7.4 E-Ticket & QR Code

Fitur: e-ticket diterbitkan setelah pembayaran terverifikasi, kode tiket unik, QR token acak 64 karakter, tampilan tiket di akun customer, dan unduh PDF berisi QR asli.

<p align="center">
  <img src="docs/screenshots/07-my-tickets.png" alt="Tiket Saya" width="900">
</p>

<p align="center"><em>Gambar 10 — Halaman “Tiket Saya” dengan QR Code asli dan status tiket.</em></p>

<p align="center">
  <img src="docs/screenshots/23-e-ticket-pdf.png" alt="PDF E-Ticket" width="760">
</p>

<p align="center"><em>Gambar 11 — E-ticket PDF: data peserta, acara, kategori, status, dan QR Code.</em></p>

---

### 7.5 Dashboard Admin

Fitur: total acara, kuota tiket, tiket terjual, pendapatan, transaksi terbaru, dan aksi cepat.

<p align="center">
  <img src="docs/screenshots/11-admin-dashboard.png" alt="Dashboard Admin" width="900">
</p>

<p align="center"><em>Gambar 12 — Dashboard Super Admin.</em></p>

---

### 7.6 Manajemen Pengguna

Fitur: CRUD pengguna, role, status aktif/nonaktif, dan proteksi agar admin tidak menghapus dirinya sendiri.

<p align="center">
  <img src="docs/screenshots/12-admin-users.png" alt="Manajemen Pengguna" width="900">
</p>

<p align="center"><em>Gambar 13 — Manajemen pengguna dan role.</em></p>

---

### 7.7 Manajemen Acara & Kategori Tiket

Fitur: CRUD acara, kategori acara, jadwal, lokasi, status publikasi, upload poster (validasi MIME + nama acak), kategori tiket, harga, kuota, batas pembelian, dan periode penjualan.

<p align="center">
  <img src="docs/screenshots/13-admin-events.png" alt="Manajemen Acara" width="900">
</p>

<p align="center"><em>Gambar 14 — Daftar acara pada panel admin.</em></p>

<p align="center">
  <img src="docs/screenshots/14-admin-tickets.png" alt="Kategori Tiket" width="900">
</p>

<p align="center"><em>Gambar 15 — Pengelolaan kategori tiket: harga, kuota, stok, dan status.</em></p>

---

### 7.8 Pembayaran & Verifikasi

Fitur: daftar pembayaran, status pembayaran/booking, verifikasi manual oleh Super Admin, webhook payment gateway (opsional), payment logs, dan idempotency callback.

<p align="center">
  <img src="docs/screenshots/15-admin-payments.png" alt="Data Pembayaran" width="900">
</p>

<p align="center"><em>Gambar 16 — Data pembayaran dan tombol verifikasi manual.</em></p>

> Pada implementasi ini payment gateway masih disimulasikan. Verifikasi manual digunakan agar alur pembayaran dapat diuji tanpa integrasi gateway nyata. Callback webhook tersedia di `POST /webhooks/payment` dengan verifikasi HMAC bila `payment.webhookSecret` diisi.

---

### 7.9 Laporan

Fitur: laporan penjualan (total pendapatan, jumlah pemesanan, per acara, per kategori), daftar peserta per acara, dan rekap kehadiran/check-in.

<p align="center">
  <img src="docs/screenshots/16-reports-sales.png" alt="Laporan Penjualan" width="900">
</p>

<p align="center"><em>Gambar 17 — Laporan penjualan per acara dan per kategori tiket.</em></p>

<p align="center">
  <img src="docs/screenshots/17-reports-attendance.png" alt="Laporan Kehadiran" width="900">
</p>

<p align="center"><em>Gambar 18 — Laporan kehadiran peserta.</em></p>

<p align="center">
  <img src="docs/screenshots/18-reports-attendees.png" alt="Daftar Peserta" width="900">
</p>

<p align="center"><em>Gambar 19 — Daftar peserta dengan filter acara dan periode.</em></p>

---

### 7.10 Dashboard Organizer

Fitur: ringkasan acara yang dikelola, total kuota, tiket terjual/tersedia, pendapatan, jumlah peserta, dan akses cepat ke pengelolaan tiket.

<p align="center">
  <img src="docs/screenshots/19-organizer-dashboard.png" alt="Dashboard Organizer" width="900">
</p>

<p align="center"><em>Gambar 20 — Dashboard Event Organizer.</em></p>

---

### 7.11 Validasi QR Code (Ticket Officer)

Fitur: pemindaian QR melalui kamera (library `html5-qrcode`) dengan fallback input token manual, pengecekan status pembayaran dan status tiket, penolakan tiket yang sudah digunakan, pencatatan check-in, dan riwayat check-in.

<p align="center">
  <img src="docs/screenshots/20-officer-scan.png" alt="Scan QR" width="900">
</p>

<p align="center"><em>Gambar 21 — Halaman pemindaian QR; kamera tidak aktif pada mode screenshot sehingga digunakan input token manual.</em></p>

<p align="center">
  <img src="docs/screenshots/21-officer-validation-success.png" alt="Hasil Validasi" width="900">
</p>

<p align="center"><em>Gambar 22 — Hasil validasi tiket berhasil (check-in).</em></p>

<p align="center">
  <img src="docs/screenshots/22-officer-history.png" alt="Riwayat Check-in" width="900">
</p>

<p align="center"><em>Gambar 23 — Riwayat check-in tiket.</em></p>

---

### 7.12 Tampilan Responsif (Mobile)

<p align="center">
  <img src="docs/screenshots/24-mobile-home.png" alt="Tampilan Mobile" width="320">
</p>

<p align="center"><em>Gambar 24 — Tampilan homepage pada perangkat mobile (390 px).</em></p>

---

## 8. Kesesuaian dengan PRD

### 8.1 Ringkasan per Modul

| Modul PRD | FR | Terpenuhi Penuh | Sebagian | Belum |
|---|---:|---:|---:|---:|
| Authentication & Authorization | 7 | 6 | 0 | 1 |
| Event Management | 10 | 9 | 0 | 1 |
| Ticket Management | 8 | 8 | 0 | 0 |
| Booking | 10 | 10 | 0 | 0 |
| Payment | 9 | 6 | 1 | 2 |
| E-Ticket | 7 | 6 | 0 | 1 |
| QR Validation | 9 | 9 | 0 | 0 |
| Reporting | 8 | 1 | 5 | 2 |
| **Total** | **68** | **55 (81%)** | **6 (9%)** | **7 (10%)** |

### 8.2 FR yang Belum / Sebagian

| ID | Kebutuhan | Status | Keterangan |
|---|---|---|---|
| FR-004 | Lupa & reset password | ❌ Belum | Belum ada halaman/token reset password |
| FR-017 | Pencarian & filter acara | ❌ Belum | Katalog belum memiliki form search/filter |
| FR-038 | Integrasi payment gateway | ❌ Belum | Masih simulasi + verifikasi manual |
| FR-040 | Validasi callback pembayaran | ⚠️ Sebagian | Idempotency & nominal dicek; signature HMAC opsional |
| FR-044 | Bukti transaksi | ❌ Belum | Belum ada kuitansi/PDF pembayaran |
| FR-050 | Kirim e-ticket via email | ❌ Belum | Belum ada konfigurasi email |
| FR-061 | Export daftar acara (PDF/Excel) | ❌ Belum | Hanya tabel HTML |
| FR-062 | Export penjualan (PDF/Excel) | ⚠️ Sebagian | Laporan tersedia dalam HTML |
| FR-063 | Export transaksi pembayaran | ❌ Belum | Hanya tabel HTML |
| FR-064 | Export pendapatan per acara | ⚠️ Sebagian | Tampil di laporan HTML |
| FR-065 | Export penjualan per kategori | ⚠️ Sebagian | Tampil di laporan HTML |
| FR-066 | Export daftar peserta | ⚠️ Sebagian | Tampil di laporan HTML |
| FR-067 | Export kehadiran | ⚠️ Sebagian | Tampil di laporan HTML |

### 8.3 Non-Functional Requirements

| NFR | Status | Keterangan |
|---|---|---|
| NFR-001 Performance | ⚠️ | Belum dilakukan uji beban; halaman lokal responsif |
| NFR-002 Password hashing | ✅ | `password_hash()` / `password_verify()` |
| NFR-003 HTTPS | ⚙️ | Konfigurasi tersedia; produksi wajib HTTPS |
| NFR-004 CSRF Protection | ✅ | Filter CSRF global aktif, token di seluruh form |
| NFR-005 Validasi server | ✅ | CI4 Validation di controller |
| NFR-006 SQLi & XSS | ✅ | Query Builder/parameter binding + `esc()` |
| NFR-007 Database transaction | ✅ | Booking, stok, pembayaran, check-in |
| NFR-008 Scalability | ⚠️ | Belum diuji multi-instance |
| NFR-009 Usability | ✅ | UI Bootstrap 5, navigasi jelas |
| NFR-010 Compatibility | ✅ | Browser modern desktop/mobile |
| NFR-011 Responsive | ✅ | Grid Bootstrap responsif |
| NFR-012 Availability | ⚠️ | Bergantung infrastruktur deployment |
| NFR-013 Maintainability | ✅ | MVC + Service Layer |
| NFR-014 Backup | ❌ | Belum ada otomatisasi backup |
| NFR-015 Audit | ⚠️ | Tabel `activity_logs` tersedia, belum dipakai UI |

> Catatan: penilaian kesesuaian dilakukan secara internal berdasarkan pembacaan PRD dan pengujian manual, bukan audit formal.

---

## 9. Cara Menjalankan Aplikasi

### 9.1 Prasyarat

- PHP **8.2+** dengan ekstensi: `intl`, `mysqli`, `mbstring`, `iconv`, `dom`, `xml`, `xmlwriter`, `zip`, `curl`
- Composer
- MySQL 8 / MariaDB
- Web server (Apache/Nginx) atau PHP built-in server

### 9.2 Instalasi

```bash
git clone <repository> Ticketin
cd Ticketin

composer install

cp env .env
```

Sesuaikan `.env`:

```dotenv
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = tiketin
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306

# Opsional untuk webhook produksi
payment.webhookSecret = 'ganti-dengan-secret-anda'
```

### 9.3 Migrasi & Seeder

```bash
php spark migrate
php spark db:seed UsersSeeder
php spark db:seed DemoSeeder
```

> `RolesSeeder` tidak wajib dijalankan karena role dasar sudah dibuat oleh migrasi `CreateRoles`. Seluruh seeder bersifat idempoten (aman dijalankan ulang).

### 9.4 Menjalankan Server

```bash
php spark serve --port 8080
```

Buka `http://localhost:8080`.

Jika ekstensi PHP belum aktif di `php.ini` (seperti pada lingkungan pengembangan laporan ini), jalankan server built-in secara langsung:

```bash
php -d extension=intl.so \
    -d extension=mysqli.so \
    -d extension=iconv.so \
    -S 127.0.0.1:8080 \
    -t public \
    vendor/codeigniter4/framework/system/rewrite.php
```

### 9.5 Penjadwalan Expiry Booking

```bash
php spark booking:expire
```

Tambahkan cron (setiap 5 menit) pada server:

```cron
*/5 * * * * cd /path/to/Ticketin && php spark booking:expire >> writable/logs/expire.log 2>&1
```

### 9.6 Webhook Pembayaran (Opsional)

```
POST /webhooks/payment
Content-Type: application/json

{
  "reference": "PAY-XXXX",
  "status": "Paid",
  "amount": 605000,
  "event_id": "evt-001",
  "signature": "<hmac-sha256>"
}
```

Jika `payment.webhookSecret` diisi, signature diverifikasi dengan HMAC-SHA256. Jika kosong (mode development), callback diterima untuk memudahkan pengujian.

---

## 10. Akun Demo

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@tiketin.local` | `password123` |
| Event Organizer | `organizer@tiketin.local` | `password123` |
| Ticket Officer | `officer@tiketin.local` | `password123` |
| Customer | `customer@tiketin.local` | `password123` |

Data demo yang disediakan `DemoSeeder`:

- 4 acara terpublikasi (seminar, workshop, konser, festival) dengan poster.
- 9 kategori tiket (Early Bird, Regular, VIP).
- 1 booking **Paid** dengan 2 e-ticket (1 Valid, 1 Used).
- 1 booking **Pending** untuk mencoba halaman pembayaran.
- Riwayat check-in untuk contoh laporan kehadiran.

---

## 11. Pengujian

### 11.1 Pengujian Manual (UAT)

| No | Skenario | Hasil | Keterangan |
|---:|---|---|---|
| 1 | Customer registrasi | ✅ Berhasil | Akun tersimpan dengan role Customer |
| 2 | Login 4 role | ✅ Berhasil | Redirect sesuai dashboard role |
| 3 | Admin menambah acara | ✅ Berhasil | Acara tersimpan dan tampil |
| 4 | Customer memesan tiket | ✅ Berhasil | Booking + reservasi stok terbentuk |
| 5 | Customer membayar | ✅ Berhasil | Status Paid setelah verifikasi admin |
| 6 | Pembayaran kedaluwarsa | ✅ Berhasil | Booking Expired & stok dilepas |
| 7 | Generate e-ticket + QR | ✅ Berhasil | PDF berisi QR asli |
| 8 | Officer scan tiket valid | ✅ Berhasil | Check-in tercatat, tiket Used |
| 9 | Officer scan tiket terpakai | ✅ Berhasil | Ditolak sistem |
| 10 | Cetak laporan PDF | ❌ Belum | Laporan masih HTML; PDF baru untuk e-ticket |

**Hasil: 9 dari 10 skenario UAT berhasil.**

### 11.2 Pengujian Teknis

- **CSRF**: POST tanpa token ditolak (redirect dengan error validasi).
- **Otorisasi**: Customer diarahkan keluar dari `/admin/*`; Organizer tidak dapat membuka manajemen pengguna.
- **Stok**: Booking menambah `reserved_qty`; verifikasi pembayaran memindahkannya ke `sold_qty`; expiry mengembalikan stok.
- **QR**: Token 64 hex karakter, unik per tiket, dan divalidasi di server.
- **Check-in ganda**: Ditolak melalui pengecekan status + unique index `check_ins.e_ticket_id`.
- **PDF**: E-ticket berhasil dirender Dompdf dan QR dapat dipindai.

### 11.3 Unit Test

Repositori masih memuat contoh test bawaan CodeIgniter. Belum ada unit test khusus untuk modul PRD. Untuk menjalankan:

```bash
php spark test
# atau
vendor/bin/phpunit
```

> Pada lingkungan ini test contoh membutuhkan ekstensi `sqlite3` yang belum aktif. Pengujian fungsional dilakukan secara manual melalui browser dan HTTP client.

---

## 12. Keamanan

| Aspek | Implementasi |
|---|---|
| Password | `password_hash()` dengan `PASSWORD_DEFAULT` |
| CSRF | Filter global `csrf`, token di semua form, header `X-CSRF-TOKEN` untuk AJAX |
| XSS | Output di-escape dengan `esc()` |
| SQL Injection | Query Builder dan parameter binding |
| Otorisasi | Filter `auth` + `role`, pengecekan kepemilikan data |
| Upload | Validasi MIME (`jpg/png/webp`), ukuran maks. 2 MB, nama acak, `.htaccess` melarang eksekusi |
| QR | Token acak 32 byte, bukan nomor urut; diverifikasi di server |
| Stok | Transaksi database + `SELECT ... FOR UPDATE` |
| Callback | Idempotency `gateway_event_id`, cek nominal, HMAC opsional |
| Session | Disimpan di `writable/session`, cookie `HttpOnly` |

Catatan: HTTPS dan `forceGlobalSecureRequests` wajib diaktifkan pada lingkungan produksi.

---

## 13. Keterbatasan & Rekomendasi

### 13.1 Keterbatasan Saat Ini

1. **Payment gateway masih simulasi**; belum terhubung ke Midtrans/Xendit/OVO dll.
2. **Belum ada email/WhatsApp** untuk pengiriman e-ticket.
3. **Laporan belum dapat diexport** ke PDF/Excel (kecuali e-ticket PDF).
4. **Belum ada halaman lupa/reset password, profil customer, dan ubah password.**
5. **Belum ada halaman admin untuk daftar booking, daftar e-ticket, dan pengaturan aplikasi.**
6. **Pencarian/filter acara** belum tersedia.
7. **`activity_logs` dan `event_officers`** sudah ada di skema tetapi belum digunakan di UI.
8. **Chart.js dan DataTables** belum diintegrasikan; dashboard masih berupa kartu statistik dan tabel HTML.
9. **Unit/integration test** untuk modul bisnis belum dibuat.
10. **Backup database** belum diotomatisasi.

### 13.2 Rekomendasi Pengembangan

- Integrasikan payment gateway resmi dengan webhook tervalidasi signature.
- Tambahkan queue/email service untuk e-ticket dan notifikasi.
- Tambahkan export PDF/Excel menggunakan Dompdf + PhpSpreadsheet.
- Implementasikan reset password berbasis token dan verifikasi email.
- Tambahkan pencarian, filter kategori/tanggal, dan pagination.
- Gunakan Chart.js untuk grafik penjualan dan DataTables untuk tabel admin.
- Implementasikan audit trail pada `activity_logs` dan penugasan officer pada `event_officers`.
- Tambahkan unit test (BookingService, PaymentService, TicketService) dan integration test.
- Siapkan Docker Compose, CI/CD, backup terjadwal, dan monitoring produksi.

---

## 14. Kesimpulan

TIKETIN telah mengimplementasikan **alur inti MVP PRD** secara end-to-end: katalog acara → pemesanan → reservasi stok → pembayaran → verifikasi → penerbitan e-ticket dengan QR asli → validasi check-in → laporan.

Berdasarkan penilaian internal:

- **55 dari 68 Functional Requirements (81%)** terpenuhi penuh.
- **6 FR (9%)** terpenuhi sebagian.
- **7 FR (10%)** belum diimplementasikan, terutama pada area integrasi payment gateway, email, export laporan, dan reset password.
- **9 dari 10 skenario UAT** berhasil diuji.

Dengan demikian, proyek **sudah sesuai untuk lingkup MVP dan demonstrasi tugas**, namun **belum sepenuhnya sesuai seluruh kebutuhan PRD** yang mencakup integrasi gateway nyata, export laporan, email, dan fitur akun lanjutan. Bagian [Keterbatasan & Rekomendasi](#13-keterbatasan--rekomendasi) dapat dijadikan acuan pengembangan berikutnya.

---

## Lampiran — Daftar Screenshot

| No | File | Keterangan |
|---:|---|---|
| 1 | `01-login.png` | Halaman login |
| 2 | `02-register.png` | Halaman registrasi |
| 3 | `03-home.png` | Homepage |
| 4 | `04-events.png` | Katalog acara |
| 5 | `05-event-detail.png` | Detail acara |
| 6 | `06-customer-dashboard.png` | Dashboard customer |
| 7 | `07-my-tickets.png` | Tiket saya + QR |
| 8 | `08-booking-history.png` | Riwayat booking |
| 9 | `09-booking-form.png` | Form booking |
| 10 | `10-payment.png` | Halaman pembayaran |
| 11 | `11-admin-dashboard.png` | Dashboard admin |
| 12 | `12-admin-users.png` | Manajemen pengguna |
| 13 | `13-admin-events.png` | Manajemen acara |
| 14 | `14-admin-tickets.png` | Kategori tiket |
| 15 | `15-admin-payments.png` | Data pembayaran |
| 16 | `16-reports-sales.png` | Laporan penjualan |
| 17 | `17-reports-attendance.png` | Laporan kehadiran |
| 18 | `18-reports-attendees.png` | Daftar peserta |
| 19 | `19-organizer-dashboard.png` | Dashboard organizer |
| 20 | `20-officer-scan.png` | Scan QR |
| 21 | `21-officer-validation-success.png` | Validasi berhasil |
| 22 | `22-officer-history.png` | Riwayat check-in |
| 23 | `23-e-ticket-pdf.png` | PDF e-ticket |
| 24 | `24-mobile-home.png` | Tampilan mobile |

---

<p align="center">
  <strong>TIKETIN</strong> — Online Ticket Booking & Management System<br>
  CodeIgniter 4 · PHP · MySQL · Bootstrap 5<br>
  © 2026
</p>
