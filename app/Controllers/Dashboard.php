<?php

namespace App\Controllers;

use App\Models\KategoriTokenModel;
use App\Models\PesananTokenModel;
use App\Models\ProdukTokenModel;
use App\Models\UserModel;

/**
 * Dashboard — Halaman ringkasan utama setelah pengguna berhasil login.
 *
 * Menampilkan metrik KPI yang beradaptasi sesuai role:
 * - Admin: Total Pendapatan, Pesanan Pending, Total Inventaris (beserta stok menipis), dan Total Pengguna.
 * - User : API Key Aktif, Pesanan Pending milik sendiri, serta total katalog tersedia.
 */
class Dashboard extends BaseController
{
    public function index()
    {
        $produkModel   = new ProdukTokenModel();
        $kategoriModel = new KategoriTokenModel();
        $userModel     = new UserModel();
        $pesananModel  = new PesananTokenModel();

        $isAdmin = session()->get('role') === 'admin';
        $userId  = (int) session()->get('user_id');

        // Hitung statistik umum katalog dan pengguna
        $totalProduk   = $produkModel->countAllResults();
        $totalKategori = $kategoriModel->countAllResults();
        $stokMenipis   = (new ProdukTokenModel())->where('stok <', 5)->countAllResults();
        $totalUser     = $userModel->countAllResults();

        // Ambil 5 paket token AI terbaru untuk tabel ringkasan bawah
        $paketTerbaru = (new ProdukTokenModel())
            ->select('produk_token.*, kategori_token.nama_kategori, kategori_token.provider')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id')
            ->orderBy('produk_token.id', 'DESC')
            ->findAll(5);

        // Hitung metrik transaksi sesuai hak akses (Admin melihat global, User hanya melihat miliknya)
        $totalPendapatan  = $isAdmin ? $pesananModel->totalPendapatan() : 0;
        $pesananPending   = $isAdmin
            ? (new PesananTokenModel())->where('status', 'pending')->countAllResults()
            : (new PesananTokenModel())->where('user_id', $userId)->where('status', 'pending')->countAllResults();
        $pesananAktifUser = (new PesananTokenModel())->where('user_id', $userId)->where('status', 'selesai')->countAllResults();

        // Ambil maks. 5 aktivitas pesanan terakhir
        $pesananTerbaru = $isAdmin
            ? array_slice($pesananModel->semuaAdmin(), 0, 5)
            : array_slice($pesananModel->milikUser($userId), 0, 5);

        return view('dashboard/index', [
            'title'            => 'Dashboard - NexusAI Token Store',
            'totalProduk'      => $totalProduk,
            'totalKategori'    => $totalKategori,
            'stokMenipis'      => $stokMenipis,
            'totalUser'        => $totalUser,
            'totalPendapatan'  => $totalPendapatan,
            'pesananPending'   => $pesananPending,
            'pesananAktifUser' => $pesananAktifUser,
            'paketTerbaru'     => $paketTerbaru,
            'pesananTerbaru'   => $pesananTerbaru,
        ]);
    }
}
