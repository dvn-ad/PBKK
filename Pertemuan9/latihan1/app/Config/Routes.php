<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------- Halaman publik (Latihan 2-1 & 2-2) ----------
$routes->get('/', 'Home::index');
$routes->get('about', 'Page::about');
$routes->get('contact', 'Page::contact');
$routes->post('contact', 'Page::contactSend');

// ---------- Autentikasi (Latihan 2-7) ----------
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// ---------- Area admin (dilindungi filter auth) ----------
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('mahasiswa', 'Mahasiswa::index');
    $routes->get('mahasiswa/create', 'Mahasiswa::create');
    $routes->post('mahasiswa/store', 'Mahasiswa::store');
    $routes->get('mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
    $routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
    $routes->post('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');
});
