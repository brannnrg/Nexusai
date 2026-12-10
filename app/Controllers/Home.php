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

        // Ambil 6 paket token unggulan dari 6 brand/logo AI berbeda untuk ditampilkan di etalase
        $semua = (new ProdukTokenModel())
            ->select('produk_token.*, kategori_token.nama_kategori, kategori_token.provider')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id')
            ->orderBy('produk_token.id', 'ASC')
            ->findAll();

        $featured = [];
        $seenLogo = [];
        foreach ($semua as $row) {
            $kunci = ! empty($row['foto']) ? $row['foto'] : ('cat_' . $row['kategori_id']);
            if (! isset($seenLogo[$kunci])) {
                $seenLogo[$kunci] = true;
                $featured[]       = $row;
            }
            if (count($featured) >= 6) {
                break;
            }
        }
        if (count($featured) < 6) {
            $usedIds = array_column($featured, 'id');
            foreach ($semua as $row) {
                if (! in_array($row['id'], $usedIds, true)) {
                    $featured[] = $row;
                }
                if (count($featured) >= 6) {
                    break;
                }
            }
        }

        return view('home/index', [
            'title'         => 'NexusAI Token Store — Katalog API Token Frontier AI',
            'featured'      => $featured,
            'kategori'      => $kategoriModel->findAll(),
            'totalProduk'   => $produkModel->countAllResults(),
            'totalKategori' => (new KategoriTokenModel())->countAllResults(),
        ]);
    }
}
