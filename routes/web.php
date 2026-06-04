<?php
// Membuka tag PHP untuk memulai skrip server-side

/** @var \Laravel\Lumen\Routing\Router $router */
// Mendeklarasikan variabel $router sebagai objek utama pengatur rute di framework Lumen

/*
|--------------------------------------------------------------------------
| Application Routes - SITARIS Backend
|--------------------------------------------------------------------------
*/
// Bagian ini mendefinisikan seluruh alamat API yang bisa diakses oleh aplikasi SITARIS

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// ========================================================
// 1. RUTE BEBAS (TANPA PENJAGAAN SATPAM / TANPA AUTH)
// ========================================================
// Kelompok rute ini dapat diakses langsung oleh Frontend tanpa perlu validasi token

// Rute Login 
$router->post('/api/login', 'AuthController@login');

// --- RUTE MODUL KATEGORI ---
$router->get('/api/kategori', 'KategoriController@index');
$router->post('/api/kategori', 'KategoriController@store');
$router->get('/api/kategori/{id}', 'KategoriController@show'); 
$router->put('/api/kategori/{id}', 'KategoriController@update'); 
$router->delete('/api/kategori/{id}', 'KategoriController@destroy'); 

// --- RUTE MODUL BARANG ---
$router->get('/api/barang', 'BarangController@index');
$router->get('/api/barang/{id}', 'BarangController@show');
$router->post('/api/barang', 'BarangController@store');
$router->put('/api/barang/{id}', 'BarangController@update');
$router->delete('/api/barang/{id}', 'BarangController@destroy');

// --- RUTE MODUL MASTER SATUAN (SUDAH DIPINDAH & DIBERI PREFIX /api/) ---
$router->get('/api/satuan', 'SatuanController@index');
$router->post('/api/satuan', 'SatuanController@store');

// --- RUTE MODUL MASTER SUPPLIER (SUDAH DIPINDAH & DIBERI PREFIX /api/) ---
$router->get('/api/supplier', 'SupplierController@index');
$router->post('/api/supplier', 'SupplierController@store');

// --- RUTE MODUL TRANSAKSI & LALU LINTAS KEUANGAN ---
$router->get('/api/barang-masuk', 'BarangMasukController@index');  // <-- RUTE BARU UNTUK FITUR DAFTAR KEUANGAN
$router->post('/api/barang-masuk', 'BarangMasukController@store');
$router->post('/api/barang-keluar', 'BarangKeluarController@store');

// ========================================================
// 2. RUTE TERLINDUNGI (AREA AUTHENTICATED)
// ========================================================
// Bagian ini disiapkan untuk rute yang membutuhkan tingkat keamanan tinggi di masa depan
$router->group(['middleware' => 'auth'], function () use ($router) {
    // Sementara dikosongkan agar proses pengembangan dan revisi fitur berjalan lancar tanpa kendala token auth
});