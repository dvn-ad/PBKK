# PBKK Pertemuan 9 — Framework CodeIgniter

**Nama:** Davin Adiputra Suryolaksana
**NRP:** 5025241220
**Kelas:** PBKK-C
**Program Studi:** Teknik Informatika

Dokumen ini merangkum tiga tugas PBKK Pertemuan 9 beserta penjelasan cara kerja dan tangkapan layar program:

| Kode | Tugas | Folder | Port |
|---|---|---|---|
| Latihan 1 | Dasar CodeIgniter: instalasi, router, view, template, CRUD, upload, autentikasi | `latihan1/` | 8081 |
| Latihan 2.1 | Sistem Informasi Akademik (SIAKAD) | `latihan2-1/` | 8082 |
| Latihan 2.2 | Toko Online | `latihan2-2/` | 8083 |

---

## Daftar Isi

1. [Ringkasan Arsitektur](#1-ringkasan-arsitektur)
2. [Cara Menjalankan](#2-cara-menjalankan)
3. [Latihan 1 — Dasar CodeIgniter](#3-latihan-1--dasar-codeigniter)
4. [Latihan 2.1 — Sistem Informasi Akademik](#4-latihan-21--sistem-informasi-akademik)
5. [Latihan 2.2 — Toko Online](#5-latihan-22--toko-online)
6. [Struktur Folder](#6-struktur-folder)
7. [Padanan CodeIgniter 3 → 4](#7-padanan-codeigniter-3--4)
8. [Troubleshooting](#8-troubleshooting)
9. [Akun Demo](#9-akun-demo)

---

## 1. Ringkasan Arsitektur

Ketiga aplikasi memakai **CodeIgniter 4.7** dengan pola **MVC (Model–View–Controller)** dan **MySQL 8** yang dijalankan lewat Docker.

Alur satu permintaan web:

```
Browser
  → public/index.php            (front controller, bootstrap framework)
  → app/Config/Routes.php       (router: URI → Controller@method)
  → Controller                  (validasi input, panggil Model, pilih View)
  → Model ⇄ MySQL               (query & aturan data)
  → View                        (render HTML, dibungkus layout)
  → Response ke Browser
```

Pemisahan tanggung jawab:

- **Model** — hanya mengurus data: query, relasi, validasi, timestamp.
- **View** — hanya mengurus tampilan: HTML, Bootstrap, partial layout.
- **Controller** — penghubung: menerima request, memanggil model, mengirim data ke view.

Struktur khas tiap aplikasi:

```
app/
├── Config/Routes.php        # definisi URL
├── Controllers/             # logika permintaan
├── Models/                  # akses database
├── Filters/                 # auth / admin
└── Views/
    ├── layout/main.php      # kerangka halaman
    ├── partials/            # navbar, sidebar, footer
    └── <fitur>/             # halaman per fitur
public/
├── index.php                # entry point
├── assets/                  # Bootstrap & CSS lokal
└── uploads/                 # file upload
```

---

## 2. Cara Menjalankan

### 2.1 Prasyarat

- PHP **8.2+** dengan ekstensi `intl`, `mbstring`, `pdo_mysql`, `mysqli`
- Composer
- Docker + Docker Compose

### 2.2 Nyalakan database

```bash
cd Pertemuan9
docker compose up -d
```

MySQL berjalan di `127.0.0.1:3307` dengan database:

- `pbkk_latihan1`
- `pbkk_siakad`
- `pbkk_toko`

### 2.3 Impor skema & data awal

```bash
docker exec -i pbkk9-mysql mysql -uroot -proot < db/latihan1.sql
docker exec -i pbkk9-mysql mysql -uroot -proot < db/siakad.sql
docker exec -i pbkk9-mysql mysql -uroot -proot < db/toko.sql
```

### 2.4 Jalankan aplikasi

```bash
# Terminal 1
cd latihan1   && php spark serve --port 8081

# Terminal 2
cd latihan2-1 && php spark serve --port 8082

# Terminal 3
cd latihan2-2 && php spark serve --port 8083
```

Atau gunakan `./run-all.sh` untuk menyalakan database dan ketiga server sekaligus.

Buka:

- http://localhost:8081 — Latihan 1
- http://localhost:8082 — SIAKAD
- http://localhost:8083 — Toko Online

> **Catatan lingkungan:** bila ekstensi PHP belum aktif, jalankan dengan
> `PHP_INI_SCAN_DIR=/tmp/opencode/phpconf php spark serve ...` atau aktifkan
> `extension=intl`, `extension=pdo_mysql`, dan `extension=mysqli` pada `php.ini`.

---

## 3. Latihan 1 — Dasar CodeIgniter

Folder: `latihan1/` · Database: `pbkk_latihan1` · Port: **8081**

### 3.1 Instalasi dan konfigurasi

Project dibuat dengan:

```bash
composer create-project codeigniter4/appstarter latihan1
```

Konfigurasi utama berada di `.env`:

```ini
app.baseURL = 'http://localhost:8081/'
database.default.hostname = 127.0.0.1
database.default.database = pbkk_latihan1
database.default.username = pbkk
database.default.password = pbkk
database.default.DBDriver = MySQLi
database.default.port = 3307
```

Halaman beranda menampilkan biodata pembuat aplikasi.

![Beranda / biodata](docs/img/latihan1-home.png)

### 3.2 Router dan Controller

`app/Config/Routes.php` memetakan URL ke controller:

```php
$routes->get('/', 'Home::index');
$routes->get('about', 'Page::about');
$routes->get('contact', 'Page::contact');
$routes->post('contact', 'Page::contactSend');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('mahasiswa', 'Mahasiswa::index');
    $routes->get('mahasiswa/create', 'Mahasiswa::create');
    $routes->post('mahasiswa/store', 'Mahasiswa::store');
    $routes->get('mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
    $routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
    $routes->post('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');
});
```

- `/about` → `Page::about()` menampilkan penjelasan MVC.
- `/contact` → `Page::contact()` menampilkan form; `contactSend()` memvalidasi lalu menyimpan pesan ke tabel `pesan` melalui `PesanModel`.

![Halaman About](docs/img/latihan1-about.png)

![Halaman Contact](docs/img/latihan1-contact.png)

### 3.3 View dengan Bootstrap dan template SBAdmin

Tampilan memakai **Bootstrap 5.3** (disimpan lokal di `public/assets/`) dan gaya **SBAdmin**: sidebar gelap, topbar, kartu statistik, dan tabel.

Layout tunggal `app/Views/layout/main.php` memanggil partial:

```php
<?= $this->include('partials/sidebar') ?>
<?= $this->include('partials/navbar') ?>
<main class="app-content"><?= $this->renderSection('content') ?></main>
<?= $this->include('partials/footer') ?>
```

Setiap halaman cukup melakukan:

```php
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?> ... <?= $this->endSection() ?>
```

Partial yang dipisahkan: `sidebar.php`, `navbar.php`, `footer.php`, dan `pager.php` (pagination Bootstrap).

### 3.4 Model dan CRUD

`MahasiswaModel` menangani tabel `mahasiswa`:

```php
protected $table         = 'mahasiswa';
protected $allowedFields = ['nim','nama','jurusan','angkatan','email','foto'];
protected $useTimestamps = true;
protected $validationRules = [
    'nim'      => 'required|min_length[5]|max_length[20]',
    'nama'     => 'required|min_length[3]|max_length[100]',
    'jurusan'  => 'required',
    'angkatan' => 'required|integer',
    'email'    => 'permit_empty|valid_email',
];
```

`Mahasiswa` controller menyediakan **index (list + search + pagination), create, store, edit, update, delete**. Pencarian memakai `like` pada nama/NIM/jurusan, sedangkan pagination memakai `paginate(5)`.

![Daftar mahasiswa](docs/img/latihan1-mahasiswa.png)

![Form tambah mahasiswa](docs/img/latihan1-create.png)

![Form edit mahasiswa](docs/img/latihan1-edit.png)

### 3.5 Penanganan file upload

Foto diunggah lewat form `multipart/form-data`. Controller memvalidasi tipe dan ukuran, lalu memindahkan file ke `public/uploads/`:

```php
$validated = $this->validate([
    'foto' => 'is_image[foto]|max_size[foto,2048]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]',
]);

if ($validated) {
    $name = $file->getRandomName();
    $file->move(FCPATH . 'uploads', $name);
}
```

Saat edit, file lama dihapus bila ada foto baru. Nama file disimpan di kolom `mahasiswa.foto` dan ditampilkan sebagai avatar pada tabel.

### 3.6 Autentikasi dan hak akses

Login memakai `password_verify()` terhadap hash bcrypt di tabel `users`:

```php
$user = (new UserModel())->where('email', $email)->first();

if (! $user || ! password_verify($password, $user['password'])) {
    return redirect()->back()->with('error', 'Email atau password salah.');
}

session()->set('user', ['id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']]);
```

`AuthFilter` dijalankan sebelum route grup admin:

```php
if (! session()->get('user')) {
    return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
}
```

Dengan demikian `/dashboard` dan seluruh CRUD hanya bisa diakses setelah login. Logout menghapus session dan mengembalikan pengguna ke halaman login.

![Halaman login](docs/img/latihan1-login.png)

![Dashboard admin](docs/img/latihan1-dashboard.png)

---

## 4. Latihan 2.1 — Sistem Informasi Akademik

Folder: `latihan2-1/` · Database: `pbkk_siakad` · Port: **8082**

### 4.1 Fitur dan jalur kerja

| Modul | Deskripsi | Akses |
|---|---|---|
| Dashboard | Ringkasan jumlah mahasiswa, dosen, prodi, mata kuliah, KRS | Admin |
| Jurusan / Prodi | Master data fakultas dan program studi | Admin |
| Mata Kuliah | Master mata kuliah dengan SKS dan semester | Admin |
| Mahasiswa | Data mahasiswa, NIM, prodi, angkatan | Admin |
| Dosen | Data dosen, NIDN, email, prodi | Admin |
| Tahun Akademik | Pengaturan tahun & semester, satu aktif | Admin |
| Users | Kelola akun admin / dosen / mahasiswa | Admin |
| KRS | Mahasiswa pilih mata kuliah per semester aktif | Mahasiswa |
| KHS | Kartu Hasil Studi per mahasiswa per semester | Mahasiswa |
| Transkrip | Riwayat nilai lengkap + IPS/IPK per semester | Mahasiswa |
| Input Nilai | Dosen/admin input nilai angka → huruf + bobot | Admin, Dosen |
| Identitas Kampus | Profil kampus | Publik |
| Tentang Kampus | Sejarah & visi misi kampus | Publik |
| Informasi Kampus | Berita & informasi kampus | Publik |
| Hubungi Kami | Form kontak tersimpan ke database | Publik |

**Role & hak akses:** admin (semua), dosen (input nilai, lihat data), mahasiswa (KRS, KHS, transkrip, profil).

#### Contoh alur KRS
1. Mahasiswa login → halaman **KRS**.
2. Pilih satu atau lebih mata kuliah pada semester akademik yang aktif.
3. Simpan → data masuk ke tabel `krs` dan `krs_detail`, status `disetujui`.
4. Buka **KHS** untuk melihat nilai & SKS yang diambil.
5. Buka **Transkrip** untuk melihat IPS/IPK kumulatif.

#### Contoh alur Input Nilai (dosen)
1. Dosen login → halaman **Input Nilai**.
2. Pilih KRS detail (mahasiswa + mata kuliah).
3. Masukkan nilai angka (0–100).
4. Sistem otomatis menentukan nilai huruf (A, AB, B, BC, C, D, E) dan bobot (4, 3.5, 3, 2.5, 2, 1, 0).
5. Nilai muncul pada KHS & Transkrip mahasiswa terkait.

![Halaman Identitas Kampus](docs/img/siakad-identitas.png)

![Dashboard Admin](docs/img/siakad-dashboard.png)

![Master Data Mahasiswa](docs/img/siakad-mahasiswa.png)

![KRS Mahasiswa](docs/img/siakad-krs.png)

![Form Tambah KRS](docs/img/siakad-krs-create.png)

![Kartu Hasil Studi](docs/img/siakad-khs.png)

![Transkrip Nilai](docs/img/siakad-transkrip.png)

![Input Nilai Dosen](docs/img/siakad-nilai.png)

---

## 5. Latihan 2.2 — Toko Online

Folder: `latihan2-2/` · Database: `pbkk_toko` · Port: **8083**

### 5.1 Fitur dan jalur kerja

| Modul | Deskripsi | Akses |
|---|---|---|
| Katalog Produk | Daftar produk dengan gambar, harga, stok, kategori | Publik |
| Detail Produk | Halaman lengkap produk + tombol tambah ke keranjang | Publik |
| Kategori | Filter produk berdasarkan kategori | Publik |
| Keranjang | Tambah, ubah qty, hapus item, hitung total | Login (user) |
| Checkout | Form pengiriman, buat pesanan, kurangi stok, generate invoice | Login (user) |
| Invoice | Daftar & detail pesanan user sendiri | Login (user) |
| Konfirmasi Bayar | Ubah status invoice menjadi `dibayar` | Login (user) |
| Admin Dashboard | Statistik produk, pesanan, pendapatan, stok menipis | Admin |
| Produk CRUD | Tambah/edit/hapus produk + upload gambar | Admin |
| Kategori CRUD | Kelola kategori produk | Admin |
| Kelola Stok | Update stok massal | Admin |
| Pesanan | Lihat semua pesanan, ubah status (pending/dibayar/dikirim/selesai) | Admin |
| Register / Login / Logout | Autentikasi user dan admin | Publik / Login |

**Role & hak akses:** admin (kelola toko), user (belanja, lihat invoice sendiri).

#### Contoh alur belanja
1. Login sebagai user → halaman **Katalog Produk**.
2. Klik produk → **Detail Produk** → tombol "Tambah ke Keranjang".
3. Buka **Keranjang** → periksa item & total.
4. Klik **Checkout** → isi nama, telepon, alamat → klik "Buat Pesanan".
5. Sistem generate **kode invoice** (format `INV-YYYYMMDD-####`), kurangi stok, buat pesanan + detail.
6. Buka **Invoice Saya** → lihat detail pesanan → konfirmasi pembayaran.
7. Admin mengubah status pesanan (`pending` → `dibayar` → `dikirim` → `selesai`).

#### Pembayaran
Pembayaran memakai transfer bank manual (BCA). User mengonfirmasi melalui tombol pada halaman konfirmasi invoice; admin verifikasi dan mengubah status pesanan.

![Katalog Produk](docs/img/toko-home.png)

![Halaman Login](docs/img/toko-login.png)

![Halaman Register](docs/img/toko-register.png)

![Detail Produk](docs/img/toko-produk-detail.png)

![Keranjang Belanja](docs/img/toko-keranjang.png)

![Checkout Pesanan](docs/img/toko-checkout.png)

![Daftar Invoice](docs/img/toko-invoice.png)

---

## 6. Struktur Folder

```
Pertemuan9/
├── README.md                  # dokumen ini
├── docker-compose.yml         # MySQL 8 (port 3307)
├── run-all.sh                 # jalankan DB + 3 server
├── db/
│   ├── latihan1.sql
│   ├── siakad.sql
│   └── toko.sql
├── docs/img/                  # tangkapan layar
├── latihan1/                  # CodeIgniter 4 — Latihan 1
├── latihan2-1/                # CodeIgniter 4 — SIAKAD
└── latihan2-2/                # CodeIgniter 4 — Toko Online
```

---

## 7. Padanan CodeIgniter 3 → 4

Tutorial asli pada blog menggunakan CodeIgniter 3. Karena lingkungan praktikum memakai PHP 8.5, ketiga tugas diimplementasikan dengan **CodeIgniter 4** yang kompatibel. Padanannya:

| CodeIgniter 3 | CodeIgniter 4 |
|---|---|
| `application/config/routes.php` | `app/Config/Routes.php` |
| `application/controllers/` | `app/Controllers/` |
| `application/models/` | `app/Models/` |
| `application/views/` | `app/Views/` |
| `$this->load->view()` | `view()` / `$this->extend()` |
| `$this->load->model()` | `new NamaModel()` / `model()` |
| `$this->db->...` | Query Builder pada Model |
| `$this->session->userdata()` | `session()->get()` |
| `$this->input->post()` | `$this->request->getPost()` |
| `$this->form_validation` | `$this->validate()` |
| Hooks / libraries auth | **Filters** (`app/Filters/`) |
| `base_url()` | `base_url()` (sama) |

Perbedaan konsep penting: CI4 memakai **namespace**, **Composer autoload**, **filter**, dan **entity/model** yang lebih terstruktur. Routing tetap sederhana dan eksplisit di `Routes.php`.

---

## 8. Troubleshooting

| Gejala | Penyebab & solusi |
|---|---|
| `Class "IntlDateFormatter" not found` | Ekstensi `intl` belum aktif. Aktifkan di `php.ini` atau jalankan dengan `PHP_INI_SCAN_DIR=...`. |
| `Unable to connect to the database` | Container MySQL belum siap. Jalankan `docker compose up -d`, tunggu ±15 detik, cek `docker ps`. |
| `Access denied for user 'pbkk'` | Database belum diimpor atau user belum dibuat. Jalankan ulang `db/*.sql`. |
| Halaman 404 | Pastikan server dijalankan dari folder aplikasi dan port sesuai. |
| Upload gagal | Pastikan folder `public/uploads/` dapat ditulis dan ukuran file ≤ 2 MB. |
| Port 8081–8083 terpakai | Hentikan proses lama atau ganti port saat `php spark serve --port`. |

---

## 9. Akun Demo

| Aplikasi | Role | Email | Password |
|---|---|---|---|
| Latihan 1 | Admin | `admin@pbkk.test` | `admin123` |
| SIAKAD | Admin | `admin@pbkk.test` | `admin123` |
| SIAKAD | Dosen | `dosen@pbkk.test` | `dosen123` |
| SIAKAD | Mahasiswa | `mahasiswa@pbkk.test` | `mhs123` |
| Toko Online | Admin | `admin@pbkk.test` | `admin123` |
| Toko Online | User | `user@pbkk.test` | `user123` |
