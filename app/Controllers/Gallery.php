<?php

namespace App\Controllers;

use App\Models\KategoriTokenModel;
use App\Models\ProdukTokenModel;

/**
 * Gallery — Controller tampilan visual kartu spesimen model & paket token AI.
 *
 * Mendukung filter cepat berdasarkan tab kategori/provider (?kategori=ID).
 */
class Gallery extends BaseController
{
    public function index()
    {
        // Ambil ID kategori dari query string (?kategori=...), 0 berarti tampilkan semua
        $kategoriId = (int) $this->request->getGet('kategori');

        // Query produk beserta nama kategori & provider untuk ditampilkan di kartu spesimen
        $query = (new ProdukTokenModel())
            ->select('produk_token.*, kategori_token.nama_kategori, kategori_token.provider')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id')
            ->orderBy('produk_token.id', 'DESC');

        if ($kategoriId > 0) {
            $query = $query->where('produk_token.kategori_id', $kategoriId);
        }

        return view('gallery/index', [
            'title'      => 'Gallery Model AI - NexusAI Token Store',
            'produk'     => $query->findAll(),
            'kategori'   => (new KategoriTokenModel())->findAll(),
            'kategoriId' => $kategoriId,
        ]);
    }
}
