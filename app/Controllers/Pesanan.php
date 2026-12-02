<?php

namespace App\Controllers;

use App\Models\PesananTokenModel;
use App\Models\ProdukTokenModel;

/**
 * Pesanan — Controller transaksi pemesanan paket token dari sisi pengguna (User/Admin).
 *
 * Menangani:
 * - `index()`: menampilkan riwayat pesanan pribadi, ringkasan belanja, dan API key voucher yang aktif.
 * - `buat()` : membuat pesanan baru secara transaksional (cek stok -> kurangi stok -> catat invoice).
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
     * Menggunakan Database Transaction agar pemotongan stok & pencatatan invoice bersifat atomik.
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

        $produkModel = new ProdukTokenModel();
        $produk      = $produkModel->find($produkId);

        if (! $produk) {
            return redirect()->back()->with('error', 'Paket token tidak ditemukan.');
        }

        // Pastikan stok tersedia sebelum memproses transaksi
        if ((int) $produk['stok'] < $jumlah) {
            return redirect()->back()->with('error', 'Stok lisensi tidak mencukupi. Tersisa ' . $produk['stok'] . ' unit.');
        }

        // Mulai transaksi database (all-or-nothing) agar stok tidak terpotong bila insert gagal
        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Kurangi stok produk sesuai jumlah yang dipesan
        $produkModel->update($produkId, [
            'stok' => (int) $produk['stok'] - $jumlah,
        ]);

        // 2. Buat record pesanan baru dengan status awal 'pending' menunggu verifikasi Admin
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
}
