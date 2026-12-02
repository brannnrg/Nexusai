<?php

namespace App\Controllers;

use App\Models\KategoriTokenModel;
use App\Models\ProdukTokenModel;

/**
 * About — Controller halaman informasi profil platform, arsitektur keamanan,
 * dan direktori provider AI yang terhubung ke katalog.
 */
class About extends BaseController
{
    public function index()
    {
        return view('about/index', [
            'title'         => 'About Us - NexusAI Token Store',
            'totalKategori' => (new KategoriTokenModel())->countAllResults(),
            'totalProduk'   => (new ProdukTokenModel())->countAllResults(),
            'kategori'      => (new KategoriTokenModel())->findAll(),
        ]);
    }
}
