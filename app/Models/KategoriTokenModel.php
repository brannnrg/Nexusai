<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * KategoriTokenModel — Representasi tabel `kategori_token`.
 *
 * Menyimpan pengelompokan seri model dan nama penyedia (provider) AI seperti
 * Anthropic, Google DeepMind, OpenAI, Moonshot AI, dan DeepSeek / Alibaba.
 * Berelasi 1-ke-Banyak (One-to-Many) terhadap tabel `produk_token`.
 */
class KategoriTokenModel extends Model
{
    protected $table         = 'kategori_token';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_kategori', 'provider'];
    protected $useTimestamps = true;
}
