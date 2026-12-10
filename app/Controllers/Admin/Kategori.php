<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriTokenModel;
use App\Models\ProdukTokenModel;

/**
 * Admin\Kategori — Controller CRUD Kategori & Provider AI (khusus role Admin).
 *
 * Memungkinkan Administrator menambahkan, mengedit, atau menghapus provider dan
 * seri model AI secara langsung dari konsol web tanpa menyentuh database manual.
 */
class Kategori extends BaseController
{
    /** Menampilkan form tambah kategori & daftar seluruh kategori/provider beserta jumlah paket. */
    public function index()
    {
        $db   = \Config\Database::connect();
        $rows = $db->table('kategori_token k')
            ->select('k.*, COUNT(p.id) AS jumlah_produk')
            ->join('produk_token p', 'p.kategori_id = k.id AND p.deleted_at IS NULL', 'left')
            ->groupBy('k.id')
            ->orderBy('k.id', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/kategori/index', [
            'title'    => 'Kelola Kategori - NexusAI Token Store',
            'kategori' => $rows,
        ]);
    }

    /** Menambahkan kategori/provider AI baru (POST /admin/kategori/simpan). */
    public function simpan()
    {
        $provider = trim((string) $this->request->getPost('provider'));
        $nama     = trim((string) $this->request->getPost('nama_kategori'));

        if ($provider === '' || mb_strlen($provider) > 100 || $nama === '' || mb_strlen($nama) > 150) {
            return redirect()->back()->withInput()
                ->with('error', 'Nama provider (maks 100) dan kategori seri model (maks 150) wajib diisi.');
        }

        (new KategoriTokenModel())->insert([
            'provider'      => $provider,
            'nama_kategori' => $nama,
        ]);

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori "' . $nama . '" berhasil ditambahkan.');
    }

    /** Memperbarui data kategori/provider yang sudah ada (POST /admin/kategori/{id}/update). */
    public function update(int $id)
    {
        $model = new KategoriTokenModel();
        if (! $model->find($id)) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }

        $provider = trim((string) $this->request->getPost('provider'));
        $nama     = trim((string) $this->request->getPost('nama_kategori'));

        if ($provider === '' || mb_strlen($provider) > 100 || $nama === '' || mb_strlen($nama) > 150) {
            return redirect()->back()->with('error', 'Nama provider dan kategori wajib diisi.');
        }

        $model->update($id, [
            'provider'      => $provider,
            'nama_kategori' => $nama,
        ]);

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /** Menghapus kategori bila belum dipakai oleh produk apa pun (POST /admin/kategori/{id}/hapus). */
    public function hapus(int $id)
    {
        $model = new KategoriTokenModel();
        if (! $model->find($id)) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }

        $dipakai = (new ProdukTokenModel())->where('kategori_id', $id)->countAllResults();
        if ($dipakai > 0) {
            return redirect()->back()
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh ' . $dipakai . ' paket token.');
        }

        $model->delete($id);

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
