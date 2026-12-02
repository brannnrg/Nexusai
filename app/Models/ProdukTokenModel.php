<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ProdukTokenModel — Representasi tabel `produk_token` (katalog utama paket API Token AI).
 *
 * Menggunakan Soft Deletes (`deleted_at`) agar produk yang dihapus tidak merusak
 * riwayat relasi foreign key pada tabel transaksi `pesanan_token`.
 */
class ProdukTokenModel extends Model
{
    protected $table          = 'produk_token';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true; // Penghapusan hanya mengisi timestamp deleted_at, data tetap aman
    protected $allowedFields  = [
        'kategori_id',
        'kode_token',
        'nama_paket',
        'kuota_token',
        'harga',
        'stok',
        'foto',
    ];
    protected $useTimestamps = true;

    /**
     * Mengambil daftar paket API token yang sudah di-JOIN dengan tabel `kategori_token`.
     * Mendukung pencarian kata kunci (nama paket, kode token, kuota, provider),
     * filter kategori, pengurutan (sort), dan pagination otomatis CodeIgniter 4.
     *
     * @param string|null $keyword    Kata kunci pencarian opsional
     * @param int|null    $kategoriId ID kategori untuk filter opsional
     * @param int         $perHalaman Jumlah baris per halaman (default: 8)
     * @param string|null $sort       Opsi urutan: harga_asc | harga_desc | stok_desc | default terbaru
     */
    public function daftar(
        ?string $keyword = null,
        ?int $kategoriId = null,
        int $perHalaman = 8,
        ?string $sort = null
    ): array {
        // Gabungkan data produk dengan nama kategori dan provider dari tabel kategori_token
        $query = $this->select('produk_token.*, kategori_token.nama_kategori, kategori_token.provider')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id');

        // Jika ada kata kunci, bungkus kondisi OR dalam groupStart/groupEnd agar tidak bentrok dengan filter lain
        if ($keyword) {
            $query = $query->groupStart()
                ->like('produk_token.nama_paket', $keyword)
                ->orLike('produk_token.kode_token', $keyword)
                ->orLike('produk_token.kuota_token', $keyword)
                ->orLike('kategori_token.provider', $keyword)
                ->groupEnd();
        }

        // Filter berdasarkan kategori provider jika dipilih
        if ($kategoriId) {
            $query = $query->where('produk_token.kategori_id', $kategoriId);
        }

        // Terapkan pengurutan berdasarkan pilihan dropdown user (whitelist via switch)
        switch ($sort) {
            case 'harga_asc':
                $query = $query->orderBy('produk_token.harga', 'ASC');
                break;
            case 'harga_desc':
                $query = $query->orderBy('produk_token.harga', 'DESC');
                break;
            case 'stok_desc':
                $query = $query->orderBy('produk_token.stok', 'DESC');
                break;
            default:
                $query = $query->orderBy('produk_token.id', 'DESC');
                break;
        }

        return $query->paginate($perHalaman);
    }

    /**
     * Mengambil seluruh data produk beserta kategori tanpa pagination (digunakan untuk Export CSV Admin).
     */
    public function semuaDenganKategori(): array
    {
        return $this->select('produk_token.*, kategori_token.nama_kategori, kategori_token.provider')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id')
            ->orderBy('produk_token.id', 'DESC')
            ->findAll();
    }
}
