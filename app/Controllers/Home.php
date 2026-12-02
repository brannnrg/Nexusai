<?php

namespace App\Controllers;

use App\Models\KategoriTokenModel;
use App\Models\ProdukTokenModel;

/**
 * Home — Controller halaman depan (Storefront Publik).
 *
 * Jika pengunjung sudah login, langsung diarahkan ke /dashboard.
 * Jika belum login (tamu), menampilkan etalase publik beserta 6 paket unggulan
 * dan ringkasan jumlah katalog langsung dari database MySQL.
 */
class Home extends BaseController
{
    public function index()
    {
        // Pengguna yang sudah memiliki sesi aktif langsung masuk ke meja kerja /dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $produkModel   = new ProdukTokenModel();
        $kategoriModel = new KategoriTokenModel();

        // Ambil 6 paket token unggulan lengkap dengan nama kategori & provider untuk ditampilkan di etalase
        $featured = (new ProdukTokenModel())
            ->select('produk_token.*, kategori_token.nama_kategori, kategori_token.provider')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id')
            ->orderBy('produk_token.id', 'ASC')
            ->findAll(6);

        return view('home/index', [
            'title'         => 'NexusAI Token Store — Katalog API Token Frontier AI',
            'featured'      => $featured,
            'kategori'      => $kategoriModel->findAll(),
            'totalProduk'   => $produkModel->countAllResults(),
            'totalKategori' => (new KategoriTokenModel())->countAllResults(),
        ]);
    }
}
