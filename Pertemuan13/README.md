# Halo Bro — Pertemuan 13

## Preview

### Halaman `/halo` (Router langsung)

<img src="screenshot-halo.png" alt="Halaman /halo menampilkan Halo, bro" width="600">

### Halaman `/halo-juga` (Controller + View)

<img src="screenshot-halo-juga.png" alt="Halaman /halo-juga menampilkan halo juga, bro dalam HTML lengkap" width="600">

## Struktur Project

```
Pertemuan13/
├── routes/web.php              # Daftar semua routing URL
├── app/Http/Controllers/SiteController.php  # Controller untuk /halo-juga
├── resources/views/halo_juga.blade.php      # View HTML lengkap
├── .env                        # Konfigurasi lingkungan (SESSION_DRIVER=file)
└── README.md
```

## Routing (`routes/web.php`)

Semua URL didaftarkan secara manual di `routes/web.php`. Ada dua route yang ditambahkan:

```php
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo, bro';
});

Route::get('/halo-juga', [SiteController::class, 'haloJuga']);
```

- `GET /halo` → langsung mengembalikan string `"Halo, bro"` dari router (tanpa controller).
- `GET /halo-juga` → dipetakan ke method `haloJuga()` di `SiteController`.

## Controller (`app/Http/Controllers/SiteController.php`)

Dibuat dengan perintah Artisan:

```bash
php artisan make:controller SiteController
```

Controller hanya memiliki satu method yang mengembalikan view:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function haloJuga(): View
    {
        return view('halo_juga');
    }
}
```


## View (`resources/views/halo_juga.blade.php`)

File view berisi HTML lengkap dengan tag `<html>`, `<head>`, dan `<body>`:

```html
<html>
    <head>
        <title></title>
    </head>
    <body>
        halo juga, bro
    </body>
</html>
```

Method `view('halo_juga')` akan mencari file `resources/views/halo_juga.blade.php` dan merendernya ke browser.

## Cara Menjalankan

Pastikan PHP dan Composer sudah terpasang, lalu jalankan server development:

```bash
composer install
php artisan serve
```

Buka browser dan kunjungi:

- `http://localhost:8000/halo`
- `http://localhost:8000/halo-juga`

## Catatan Lingkungan

Driver sesi diatur ke `file` (bukan `database`) di `.env` karena ekstensi PDO SQLite tidak tersedia di lingkungan ini:

```
SESSION_DRIVER=file
```

Ini mencegah error `could not find driver` saat mengakses halaman yang menggunakan sesi Laravel.

## Teknologi

- [Laravel Framework](https://laravel.com) (v13)
- PHP 8.5
- Composer

---