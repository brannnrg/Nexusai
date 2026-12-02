<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PesananTokenModel — Representasi tabel transaksi `pesanan_token`.
 *
 * Menghubungkan tabel `users` (pemesan) dan `produk_token` (paket yang dibeli),
 * menyimpan snapshot harga satuan, total harga, status verifikasi (`pending`, `selesai`, `batal`),
 * serta kode voucher API key yang diterbitkan ketika pesanan disetujui oleh Admin.
 */
class PesananTokenModel extends Model
{
    protected $table         = 'pesanan_token';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode_invoice',
        'user_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'status',
        'api_key_voucher',
        'catatan',
    ];
    protected $useTimestamps = true;

    /**
     * Mengambil riwayat pesanan milik satu user tertentu beserta detail paket & provider AI.
     */
    public function milikUser(int $userId): array
    {
        return $this->select(
            'pesanan_token.*, produk_token.kode_token, produk_token.nama_paket, produk_token.kuota_token, kategori_token.provider'
        )
            ->join('produk_token', 'produk_token.id = pesanan_token.produk_id')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id')
            ->where('pesanan_token.user_id', $userId)
            ->orderBy('pesanan_token.id', 'DESC')
            ->findAll();
    }

    /**
     * Mengambil seluruh pesanan pelanggan untuk panel Admin (JOIN 4 tabel: pesanan, users, produk, kategori).
     * Mendukung filter status opsional (`pending`, `selesai`, `batal`).
     */
    public function semuaAdmin(?string $status = null): array
    {
        $query = $this->select(
            'pesanan_token.*, users.nama AS nama_user, users.email AS email_user, produk_token.kode_token, produk_token.nama_paket, produk_token.kuota_token, kategori_token.provider'
        )
            ->join('users', 'users.id = pesanan_token.user_id')
            ->join('produk_token', 'produk_token.id = pesanan_token.produk_id')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id')
            ->orderBy('pesanan_token.id', 'DESC');

        // Whitelist status agar query aman dari input tidak valid
        if ($status && in_array($status, ['pending', 'selesai', 'batal'], true)) {
            $query = $query->where('pesanan_token.status', $status);
        }

        return $query->findAll();
    }

    /**
     * Menghitung akumulasi pendapatan (IDR) hanya dari pesanan berstatus `selesai`.
     */
    public function totalPendapatan(): int
    {
        $row = $this->selectSum('total_harga')
            ->where('status', 'selesai')
            ->first();

        return (int) ($row['total_harga'] ?? 0);
    }

    /**
     * Menghasilkan kode invoice unik dengan format INV-YYYYMMDD-XXXXXX (acak kriptografis).
     */
    public static function generateInvoice(): string
    {
        return 'INV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    /**
     * Menghasilkan voucher API key unik berawalan `nx_live_` (32 karakter hex acak).
     */
    public static function generateVoucherKey(): string
    {
        return 'nx_live_' . bin2hex(random_bytes(16));
    }
}
