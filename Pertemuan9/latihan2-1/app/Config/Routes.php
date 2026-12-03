<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ------------------------------------------------------------
// Halaman publik
// ------------------------------------------------------------
$routes->get('/', 'Page::identitas');
$routes->get('identitas', 'Page::identitas');
$routes->get('tentang', 'Page::tentang');
$routes->get('informasi', 'Page::informasi');
$routes->get('kontak', 'Page::kontak');
$routes->post('kontak', 'Page::kontakSend');

// ------------------------------------------------------------
// Autentikasi
// ------------------------------------------------------------
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// ------------------------------------------------------------
// Area terautentikasi
// ------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('profil', 'Profile::index');
    $routes->post('profil/password', 'Profile::updatePassword');

    // ---------------- Data Master (khusus admin) ----------------
    $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
        // Jurusan
        $routes->get('jurusan', 'Jurusan::index');
        $routes->get('jurusan/create', 'Jurusan::create');
        $routes->post('jurusan/store', 'Jurusan::store');
        $routes->get('jurusan/edit/(:num)', 'Jurusan::edit/$1');
        $routes->post('jurusan/update/(:num)', 'Jurusan::update/$1');
        $routes->post('jurusan/delete/(:num)', 'Jurusan::delete/$1');

        // Prodi
        $routes->get('prodi', 'Prodi::index');
        $routes->get('prodi/create', 'Prodi::create');
        $routes->post('prodi/store', 'Prodi::store');
        $routes->get('prodi/edit/(:num)', 'Prodi::edit/$1');
        $routes->post('prodi/update/(:num)', 'Prodi::update/$1');
        $routes->post('prodi/delete/(:num)', 'Prodi::delete/$1');

        // Mata Kuliah
        $routes->get('mata-kuliah', 'MataKuliah::index');
        $routes->get('mata-kuliah/create', 'MataKuliah::create');
        $routes->post('mata-kuliah/store', 'MataKuliah::store');
        $routes->get('mata-kuliah/edit/(:num)', 'MataKuliah::edit/$1');
        $routes->post('mata-kuliah/update/(:num)', 'MataKuliah::update/$1');
        $routes->post('mata-kuliah/delete/(:num)', 'MataKuliah::delete/$1');

        // Mahasiswa
        $routes->get('mahasiswa', 'Mahasiswa::index');
        $routes->get('mahasiswa/create', 'Mahasiswa::create');
        $routes->post('mahasiswa/store', 'Mahasiswa::store');
        $routes->get('mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
        $routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
        $routes->post('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');

        // Dosen
        $routes->get('dosen', 'Dosen::index');
        $routes->get('dosen/create', 'Dosen::create');
        $routes->post('dosen/store', 'Dosen::store');
        $routes->get('dosen/edit/(:num)', 'Dosen::edit/$1');
        $routes->post('dosen/update/(:num)', 'Dosen::update/$1');
        $routes->post('dosen/delete/(:num)', 'Dosen::delete/$1');

        // Tahun Akademik
        $routes->get('tahun-akademik', 'TahunAkademik::index');
        $routes->get('tahun-akademik/create', 'TahunAkademik::create');
        $routes->post('tahun-akademik/store', 'TahunAkademik::store');
        $routes->get('tahun-akademik/edit/(:num)', 'TahunAkademik::edit/$1');
        $routes->post('tahun-akademik/update/(:num)', 'TahunAkademik::update/$1');
        $routes->post('tahun-akademik/delete/(:num)', 'TahunAkademik::delete/$1');
        $routes->post('tahun-akademik/aktifkan/(:num)', 'TahunAkademik::aktifkan/$1');

        // Pengguna
        $routes->get('users', 'Users::index');
        $routes->get('users/create', 'Users::create');
        $routes->post('users/store', 'Users::store');
        $routes->get('users/edit/(:num)', 'Users::edit/$1');
        $routes->post('users/update/(:num)', 'Users::update/$1');
        $routes->post('users/delete/(:num)', 'Users::delete/$1');
    });

    // ---------------- Akademik ----------------
    $routes->get('krs', 'Krs::index');
    $routes->get('krs/create', 'Krs::create', ['filter' => 'role:mahasiswa']);
    $routes->post('krs/store', 'Krs::store', ['filter' => 'role:mahasiswa']);
    $routes->get('krs/detail/(:num)', 'Krs::detail/$1');
    $routes->post('krs/delete/(:num)', 'Krs::delete/$1');
    $routes->post('krs/detail/delete/(:num)', 'Krs::detailDelete/$1');

    $routes->get('khs', 'Khs::index');
    $routes->get('transkrip', 'Transkrip::index');

    // Input nilai hanya untuk admin dan dosen
    $routes->get('nilai', 'Nilai::index', ['filter' => 'role:admin,dosen']);
    $routes->post('nilai/save/(:num)', 'Nilai::save/$1', ['filter' => 'role:admin,dosen']);
});
