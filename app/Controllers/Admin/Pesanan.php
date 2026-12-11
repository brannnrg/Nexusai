<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananTokenModel;
use App\Models\ProdukTokenModel;

/**
 * Admin\Pesanan — Controller verifikasi dan manajemen pesanan pelanggan (khusus Admin).
 *
 * Mengatur siklus hidup status pesanan secara transaksional:
 * - Menyetujui (`selesai`): menerbitkan API key voucher unik (`nx_live_...`).
 * - Membatalkan (`batal`): menghapus voucher (jika ada) dan mengembalikan stok ke `produk_token`.
 */
class Pesanan extends BaseController
{
    /** Menampilkan daftar seluruh pesanan pelanggan beserta KPI pendapatan & filter status. */
    public function index()
    {
        $status = (string) $this->request->getGet('status');
        $model  = new PesananTokenModel();

        return view('admin/pesanan/index', [
            'title'           => 'Kelola Pesanan - NexusAI Token Store',
            'orders'          => $model->semuaAdmin($status ?: null),
            'statusFilter'    => $status,
            'totalPendapatan' => $model->totalPendapatan(),
            'totalPending'    => (new PesananTokenModel())->where('status', 'pending')->countAllResults(),
            'totalSelesai'    => (new PesananTokenModel())->where('status', 'selesai')->countAllResults(),
        ]);
    }

    /**
     * Mengubah status pesanan (POST /admin/pesanan/{id}/status).
     * Otomatis menjaga konsistensi stok lisensi saat pembatalan atau pengaktifan ulang.
     */
    public function ubahStatus(int $id)
    {
        $statusBaru = (string) $this->request->getPost('status');

        // Validasi whitelist status yang diizinkan
        if (! in_array($statusBaru, ['pending', 'selesai', 'batal'], true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

        $model   = new PesananTokenModel();
        $pesanan = $model->find($id);
        if (! $pesanan) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $statusLama = (string) $pesanan['status'];
        if ($statusLama === $statusBaru) {
            return redirect()->back();
        }

        // Gunakan transaksi database agar perubahan stok dan status selalu sinkron
        $db = \Config\Database::connect();
        $db->transStart();

        // withDeleted() memastikan stok tetap bisa direferensikan meski produk sempat di-soft-delete
        $produkModel = new ProdukTokenModel();
        $produk      = $produkModel->withDeleted()->find($pesanan['produk_id']);

        // Kasus 1: Pesanan dibatalkan -> kembalikan stok lisensi secara atomik (tetap aman meski produk di-soft-delete)
        if ($statusBaru === 'batal' && $statusLama !== 'batal' && $produk) {
            $db->query(
                'UPDATE produk_token SET stok = stok + ? WHERE id = ?',
                [(int) $pesanan['jumlah'], (int) $produk['id']]
            );
        }

        // Kasus 2: Pesanan yang sebelumnya dibatalkan diaktifkan kembali -> potong stok secara atomik
        if ($statusLama === 'batal' && $statusBaru !== 'batal' && $produk) {
            $db->query(
                'UPDATE produk_token SET stok = stok - ? WHERE id = ? AND stok >= ?',
                [(int) $pesanan['jumlah'], (int) $produk['id'], (int) $pesanan['jumlah']]
            );
            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk mengaktifkan kembali pesanan ini.');
            }
        }

        // Terbitkan API key voucher saat disetujui; cabut voucher bila dibatalkan
        $update = ['status' => $statusBaru];
        if ($statusBaru === 'selesai' && empty($pesanan['api_key_voucher'])) {
            $update['api_key_voucher'] = PesananTokenModel::generateVoucherKey();
        } elseif ($statusBaru === 'batal') {
            $update['api_key_voucher'] = null;
        }

        $model->update($id, $update);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal memperbarui status pesanan.');
        }

        $msg = $statusBaru === 'selesai'
            ? 'Pesanan ' . $pesanan['kode_invoice'] . ' disetujui & API key telah diterbitkan.'
            : 'Status pesanan ' . $pesanan['kode_invoice'] . ' diperbarui menjadi ' . $statusBaru . '.';

        return redirect()->back()->with('success', $msg);
    }
}
