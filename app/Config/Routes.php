<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Root: jika sudah login tampilkan Pengajuan Cuti, jika belum diarahkan ke login lewat filter
$routes->get('/', 'PengajuanCuti::index', ['filter' => 'auth']);

// Rute Autentikasi untuk Tamu (Guest Only)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::processLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::processRegister');
});

// Rute Keluar (Logout hanya melalui POST + CSRF)
$routes->post('logout', 'Auth::logout');

// Rute Profil & Ubah Password (Semua Aktor yang Login)
$routes->group('profil', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Profile::index');
    $routes->post('update', 'Profile::updateProfile');
    $routes->post('password', 'Profile::updatePassword');
});

// Rute Pengajuan Cuti (Harus Login / Auth Only)
$routes->group('pengajuan-cuti', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'PengajuanCuti::index');
    $routes->get('create', 'PengajuanCuti::create');
    $routes->post('store', 'PengajuanCuti::store');
    $routes->get('edit/(:num)', 'PengajuanCuti::edit/$1');
    $routes->post('update/(:num)', 'PengajuanCuti::update/$1');
    $routes->post('delete/(:num)', 'PengajuanCuti::delete/$1');
    $routes->get('show/(:num)', 'PengajuanCuti::show/$1');
    $routes->get('cetak/(:num)', 'PengajuanCuti::cetak/$1');
    $routes->get('lampiran/(:num)', 'PengajuanCuti::lampiran/$1');

    // Tahap 2 (Tahap Akhir Sistem): Verifikasi Atasan Langsung (Kasubbag)
    $routes->get('pertimbangan/(:num)', 'PengajuanCuti::pertimbanganAtasan/$1');
    $routes->post('proses-pertimbangan/(:num)', 'PengajuanCuti::prosesPertimbangan/$1');
});

// Pengaturan Aturan Cuti (Cuti Bersama, CLTN, Verifikator, Hari Libur & Rollover)
$routes->group('pengaturan-cuti', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'PengaturanCuti::index');
    $routes->post('update', 'PengaturanCuti::update');
    $routes->post('verifikator', 'PengaturanCuti::updateVerifikator');
    $routes->post('hari-libur/store', 'PengaturanCuti::storeHariLibur');
    $routes->post('hari-libur/delete/(:num)', 'PengaturanCuti::deleteHariLibur/$1');
    $routes->post('rollover', 'PengaturanCuti::rolloverKuota');
});

// Laporan, Kalender Cuti, Export Excel (CSV), & Audit Log
$routes->group('laporan-cuti', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'LaporanCuti::index');
    $routes->get('export', 'LaporanCuti::export');
});

// Rute Manajemen Pegawai (Khusus Admin)
$routes->group('admin/pegawai', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'AdminPegawai::index');
    $routes->get('create', 'AdminPegawai::create');
    $routes->post('store', 'AdminPegawai::store');
    $routes->get('edit/(:num)', 'AdminPegawai::edit/$1');
    $routes->post('update/(:num)', 'AdminPegawai::update/$1');
    $routes->post('toggle-status/(:num)', 'AdminPegawai::toggleStatus/$1');
});
