<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================
// HALAMAN UTAMA
// =========================
$routes->get('/', 'Landing::index');

// LOGIN & REGISTER
$routes->get('/login', 'Auth::login');
$routes->get('/lupa_sandi', 'Auth::lupa_sandi');
$routes->post('/loginPost', 'Auth::loginPost');
$routes->get('/register', 'Auth::register');
$routes->post('/registerPost', 'Auth::registerPost');
$routes->get('/logout', 'Auth::logout');

// DASHBOARD
$routes->get('/landing', 'Landing::index');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/dashboard/manager_pusat', 'Dashboard::manager_pusat');
$routes->get('/dashboard/manager_cabang', 'Dashboard::manager_cabang');
$routes->get('/dashboard/kepala_karyawan_pusat', 'Dashboard::kepala_karyawan_pusat');
$routes->get('/dashboard/kepala_karyawan_cabang', 'Dashboard::kepala_karyawan_cabang');
$routes->get('/dashboard/kurir', 'Dashboard::kurir');

$routes->get('/produk', 'Produk::index');
$routes->get('/produk/tambah', 'Produk::tambah');
$routes->post('/produk/simpan', 'Produk::simpan');

$routes->get('/dashboard/produk', 'Dashboard::produk');
// $routes->get('/dashboard/pelaporan', 'Dashboard::pelaporan');
$routes->get('/pelaporan', 'Pelaporan::index');
$routes->get('/pelaporan/edit/(:num)', 'Pelaporan::edit/$1');
$routes->post('/pelaporan/update/(:num)', 'Pelaporan::update/$1');

$routes->get('/notifikasi/get', 'Notifikasi::getNotif');
$routes->post('/notifikasi/read/(:num)', 'Notifikasi::read/$1');

// =========================
// PERMINTAAN
// =========================
$routes->get('/permintaan', 'Permintaan::index');
$routes->post('/permintaan/simpan', 'Permintaan::simpan');

// VALIDASI PERMINTAAN
$routes->get('/permintaan/validasi/(:num)', 'Permintaan::validasi/$1');
$routes->post('/permintaan/simpanValidasi', 'Permintaan::simpanValidasi');

$routes->get('/validasi_form', 'Permintaan::validasiForm');
$routes->get('/permintaan/validasi', 'Permintaan::index');
$routes->get('permintaan/validasi/(:num)', 'Permintaan::validasi/$1');

// PILIH & SIMPAN KURIR (sinkron dengan controller)
$routes->get('/permintaan/pilihKurir/(:num)', 'Permintaan::pilihKurir/$1');
$routes->post('/permintaan/simpanKurir', 'Permintaan::simpanKurir');

// FORM PERMINTAAN
$routes->get('/permintaanform', 'PermintaanForm::index');
$routes->post('/permintaanform/simpan', 'PermintaanForm::simpan');

// VERIFIKASI
$routes->get('/verifikasi', 'Verifikasi::index');
$routes->post('/verifikasi/simpan', 'Verifikasi::simpan');

// KURIR
$routes->get('/kurir', 'Kurir::index');
$routes->get('/kurir/tambah', 'Kurir::tambah');
$routes->post('/kurir/simpan', 'Kurir::simpan');

$routes->get('/kurir', 'Kurir::index');
$routes->get('/kurir/tambah', 'Kurir::tambah');
$routes->post('/kurir/simpan', 'Kurir::simpan');

// PENERIMAAN
$routes->get('/penerimaan', 'Penerimaan::index');
$routes->post('/penerimaan/simpan', 'Penerimaan::simpan');

// =========================
// PROGRESS PENGIRIMAN
// =========================
$routes->get('/progress', 'Progress::index');
$routes->get('/progress/edit/(:num)', 'Progress::edit/$1');
$routes->post('/progress/update', 'Progress::update');

// CABANG
$routes->get('/cabang', 'Cabang::index');
$routes->get('/cabang/detail/(:num)', 'Cabang::detail/$1');

// KONTEN
$routes->get('/kontak', 'Kontak::index');

// DETAIL PERMINTAAN
$routes->get('/detail-permintaan', 'DetailPermintaan::index');
