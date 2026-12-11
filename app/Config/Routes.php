<?php

/**
 * Konfigurasi Routing Aplikasi NexusAI Token Store.
 *
 * Setiap rute dikelompokkan berdasarkan hak akses (middleware/filter):
 * 1. Rute Publik   : dapat diakses siapa saja (halaman storefront utama).
 * 2. Filter 'guest': hanya untuk pengunjung yang belum login (login & register).
 * 3. Filter 'auth' : wajib login, baik role 'user' maupun 'admin'.
 * 4. Filter 'role:admin': wajib login DAN memiliki role 'admin'.
 */

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman utama: storefront publik untuk tamu, otomatis redirect ke /dashboard jika sudah login
$routes->get('/', 'Home::index');

// Grup rute khusus tamu (pengguna yang sudah login akan diarahkan ke /dashboard oleh GuestFilter)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::login');       // Tampilkan form login
    $routes->post('login', 'Auth::attempt');    // Proses verifikasi kredensial login + CAPTCHA
    $routes->get('captcha', 'Auth::captcha');   // Generate gambar CAPTCHA dinamis (SVG)
    $routes->get('register', 'Auth::register'); // Tampilkan form pendaftaran akun
    $routes->post('register', 'Auth::store');   // Simpan akun baru (role dipaksa 'user')
});

// Grup rute terautentikasi: dapat diakses oleh semua pengguna yang sudah login (Admin & User)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'Auth::logout');     // Hapus sesi login (POST demi proteksi CSRF)
    $routes->get('dashboard', 'Dashboard::index'); // Ringkasan KPI & aktivitas terbaru
    $routes->get('produk', 'Produk::index');       // Daftar katalog paket token + pencarian/filter/sort
    $routes->get('gallery', 'Gallery::index');     // Tampilan visual kartu spesimen model AI
    $routes->get('about', 'About::index');         // Profil platform & daftar provider AI
    $routes->get('pesanan', 'Pesanan::index');              // Riwayat pesanan & API key milik pengguna
    $routes->post('pesanan/buat', 'Pesanan::buat');         // Buat pesanan baru & kurangi stok secara atomik
    $routes->post('pesanan/(:num)/batal', 'Pesanan::batal/$1');     // Batalkan pesanan pending milik sendiri
    $routes->get('pesanan/(:num)/invoice', 'Pesanan::invoice/$1');  // Cetak / Save PDF invoice transaksi
    $routes->get('profil', 'Profil::index');                // Halaman profil & ganti password pengguna
    $routes->post('profil/update', 'Profil::update');       // Perbarui nama tampilan akun
    $routes->post('profil/password', 'Profil::password');   // Ubah password dengan verifikasi password lama
});

// Grup rute khusus Administrator: dilindungi AuthFilter + RoleFilter('admin')
$routes->group('', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    // CRUD Produk Token AI
    $routes->get('produk/tambah', 'Produk::tambah');        // Form tambah paket baru
    $routes->post('produk/simpan', 'Produk::simpan');       // Validasi & simpan paket baru
    $routes->get('produk/edit/(:num)', 'Produk::edit/$1');  // Form edit paket berdasarkan ID
    $routes->post('produk/update/(:num)', 'Produk::update/$1'); // Validasi & perbarui paket
    $routes->post('produk/hapus/(:num)', 'Produk::hapus/$1');   // Soft delete paket token
    $routes->get('produk/export', 'Produk::exportCsv');         // Unduh seluruh katalog dalam format CSV

    // CRUD Kategori & Provider AI
    $routes->get('admin/kategori', 'Admin\Kategori::index');
    $routes->post('admin/kategori/simpan', 'Admin\Kategori::simpan');
    $routes->post('admin/kategori/(:num)/update', 'Admin\Kategori::update/$1');
    $routes->post('admin/kategori/(:num)/hapus', 'Admin\Kategori::hapus/$1');

    // Manajemen Pengguna (RBAC — CRUD lengkap: Lihat, Tambah, Ubah Role, Hapus)
    $routes->get('admin/pengguna', 'Admin\Pengguna::index');
    $routes->post('admin/pengguna/simpan', 'Admin\Pengguna::simpan');
    $routes->post('admin/pengguna/(:num)/role', 'Admin\Pengguna::ubahRole/$1');
    $routes->post('admin/pengguna/(:num)/hapus', 'Admin\Pengguna::hapus/$1');

    // Manajemen & Verifikasi Pesanan Pelanggan
    $routes->get('admin/pesanan', 'Admin\Pesanan::index');
    $routes->post('admin/pesanan/(:num)/status', 'Admin\Pesanan::ubahStatus/$1');
});
