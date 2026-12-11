<?php

namespace App\Controllers;

use App\Models\PesananTokenModel;
use App\Models\ProdukTokenModel;

/**
 * Pesanan — Controller transaksi pemesanan paket token dari sisi pengguna (User/Admin).
 *
 * Menangani:
 * - `index()`  : menampilkan riwayat pesanan pribadi, ringkasan belanja, dan API key voucher aktif.
 * - `buat()`   : membuat pesanan baru secara atomik (`WHERE stok >= jumlah` dalam DB transaction).
 * - `batal()`  : memungkinkan pemilik membatalkan pesanan yang masih `pending` dan mengembalikan stok.
 * - `invoice()`: menampilkan halaman struk/invoice siap cetak untuk pesanan milik sendiri atau Admin.
 */
class Pesanan extends BaseController
{
    /** Menampilkan halaman "Pesanan Saya" milik user yang sedang login. */
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $orders = (new PesananTokenModel())->milikUser($userId);

        // Hitung ringkasan KPI untuk header halaman Pesanan Saya
        $aktif   = 0;
        $pending = 0;
        $belanja = 0;
        foreach ($orders as $o) {
            if ($o['status'] === 'selesai') {
                $aktif++;
                $belanja += (int) $o['total_harga'];
            } elseif ($o['status'] === 'pending') {
                $pending++;
            }
        }

        return view('pesanan/index', [
            'title'        => 'Pesanan Saya - NexusAI Token Store',
            'orders'       => $orders,
            'totalAktif'   => $aktif,
            'totalPending' => $pending,
            'totalBelanja' => $belanja,
        ]);
    }

    /**
     * Memproses pembuatan pesanan baru (POST /pesanan/buat) dari Slide-Over Inspector Drawer.
     * Menggunakan kondisional UPDATE atomik dalam transaksi agar tidak terjadi race condition stok minus.
     */
    public function buat()
    {
        $produkId = (int) $this->request->getPost('produk_id');
        $jumlah   = (int) $this->request->getPost('jumlah');
        $catatan  = trim((string) $this->request->getPost('catatan'));

        // Validasi batas jumlah pemesanan (1–20 lisensi per transaksi)
        if ($produkId <= 0 || $jumlah < 1 || $jumlah > 20) {
            return redirect()->back()->with('error', 'Jumlah pesanan harus antara 1 sampai 20 lisensi.');
        }

        $produk = (new ProdukTokenModel())->find($produkId);
        if (! $produk) {
            return redirect()->back()->with('error', 'Paket token tidak ditemukan.');
        }

        // Mulai transaksi database (all-or-nothing)
        $db = \Config\Database::connect();
        $db->transStart();

        // Potong stok secara atomik hanya jika stok >= jumlah dan produk belum di-soft-delete
        $db->query(
            'UPDATE produk_token SET stok = stok - ? WHERE id = ? AND stok >= ? AND deleted_at IS NULL',
            [$jumlah, $produkId, $jumlah]
        );

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Stok lisensi tidak mencukupi atau baru saja habis.');
        }

        // Buat record pesanan baru dengan status awal 'pending' menunggu verifikasi Admin
        $invoice = PesananTokenModel::generateInvoice();
        (new PesananTokenModel())->insert([
            'kode_invoice' => $invoice,
            'user_id'      => (int) session()->get('user_id'),
            'produk_id'    => $produkId,
            'jumlah'       => $jumlah,
            'harga_satuan' => (int) $produk['harga'],
            'total_harga'  => (int) $produk['harga'] * $jumlah,
            'status'       => 'pending',
            'catatan'      => $catatan !== '' ? mb_substr($catatan, 0, 255) : null,
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal memproses pesanan. Silakan coba lagi.');
        }

        return redirect()->to('/pesanan')
            ->with('success', 'Pesanan ' . $invoice . ' berhasil dibuat! Menunggu aktivasi API key oleh Admin.');
    }

    /**
     * Membatalkan pesanan milik sendiri selama berstatus `pending` (POST /pesanan/{id}/batal).
     * Otomatis mengembalikan stok lisensi ke tabel `produk_token`.
     */
    public function batal(int $id)
    {
        $userId  = (int) session()->get('user_id');
        $model   = new PesananTokenModel();
        $pesanan = $model->where('id', $id)->where('user_id', $userId)->first();

        if (! $pesanan) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($pesanan['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pesanan berstatus pending yang dapat dibatalkan.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Kunci status secara atomik agar klik ganda tidak pernah mengembalikan stok dua kali
        $db->query(
            'UPDATE pesanan_token SET status = ?, api_key_voucher = NULL, updated_at = NOW() WHERE id = ? AND user_id = ? AND status = ?',
            ['batal', $id, $userId, 'pending']
        );

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Pesanan sudah diproses atau dibatalkan sebelumnya.');
        }

        $db->query(
            'UPDATE produk_token SET stok = stok + ? WHERE id = ?',
            [(int) $pesanan['jumlah'], (int) $pesanan['produk_id']]
        );

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal membatalkan pesanan.');
        }

        return redirect()->to('/pesanan')
            ->with('success', 'Pesanan ' . $pesanan['kode_invoice'] . ' berhasil dibatalkan & stok dikembalikan.');
    }

    /**
     * Menampilkan halaman Invoice siap cetak / Save PDF (GET /pesanan/{id}/invoice).
     * Dapat dibuka oleh pemilik pesanan atau Administrator.
     */
    public function invoice(int $id)
    {
        $order = (new PesananTokenModel())
            ->select(
                'pesanan_token.*, users.nama AS nama_user, users.email AS email_user, produk_token.kode_token, produk_token.nama_paket, produk_token.kuota_token, kategori_token.provider, kategori_token.nama_kategori'
            )
            ->join('users', 'users.id = pesanan_token.user_id')
            ->join('produk_token', 'produk_token.id = pesanan_token.produk_id')
            ->join('kategori_token', 'kategori_token.id = produk_token.kategori_id')
            ->where('pesanan_token.id', $id)
            ->first();

        if (! $order) {
            return redirect()->to('/pesanan')->with('error', 'Invoice tidak ditemukan.');
        }

        $isOwner = (int) $order['user_id'] === (int) session()->get('user_id');
        $isAdmin = session()->get('role') === 'admin';
        if (! $isOwner && ! $isAdmin) {
            return redirect()->to('/pesanan')->with('error', 'Anda tidak memiliki akses ke invoice tersebut.');
        }

        return view('pesanan/invoice', [
            'title' => 'Invoice ' . $order['kode_invoice'] . ' - NexusAI',
            'order' => $order,
        ]);
    }
}
