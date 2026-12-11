<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananTokenModel;
use App\Models\UserModel;

/**
 * Admin\Pengguna — Controller manajemen akun & hak akses pengguna (khusus role Admin).
 *
 * Mendukung CRUD lengkap: melihat daftar akun, menambahkan akun baru, mengubah peran
 * ('admin'/'user'), serta menghapus akun yang tidak memiliki riwayat transaksi.
 */
class Pengguna extends BaseController
{
    protected $helpers = ['form'];

    /** Menampilkan tabel seluruh pengguna terdaftar beserta form tambah & pengubah role. */
    public function index()
    {
        $db    = \Config\Database::connect();
        $users = $db->table('users u')
            ->select('u.*, COUNT(p.id) AS jumlah_pesanan')
            ->join('pesanan_token p', 'p.user_id = u.id', 'left')
            ->groupBy('u.id')
            ->orderBy('u.id', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/pengguna/index', [
            'title' => 'Kelola Pengguna - NexusAI Token Store',
            'users' => $users,
        ]);
    }

    /** Menambahkan akun pengguna baru dari konsol Admin (POST /admin/pengguna/simpan). */
    public function simpan()
    {
        $nama     = trim((string) $this->request->getPost('nama'));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $role     = (string) $this->request->getPost('role');

        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
            return redirect()->back()->withInput()->with('error', 'Nama lengkap harus antara 3 hingga 100 karakter.');
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            return redirect()->back()->withInput()->with('error', 'Format email tidak valid.');
        }

        if (strlen($password) < 8) {
            return redirect()->back()->withInput()->with('error', 'Password minimal 8 karakter.');
        }

        if (! in_array($role, ['admin', 'user'], true)) {
            return redirect()->back()->withInput()->with('error', 'Role tidak valid.');
        }

        $model = new UserModel();
        if ($model->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email tersebut sudah terdaftar.');
        }

        $model->insert([
            'nama'     => $nama,
            'email'    => $email,
            'password' => $password,
            'role'     => $role,
        ]);

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna ' . $nama . ' berhasil ditambahkan.');
    }

    /** Memperbarui role pengguna berdasarkan ID (POST /admin/pengguna/{id}/role). */
    public function ubahRole(int $id)
    {
        $role = $this->request->getPost('role');

        // Whitelist role: hanya menerima nilai 'admin' atau 'user'
        if (! in_array($role, ['admin', 'user'], true)) {
            return redirect()->back()->with('error', 'Role tidak valid.');
        }

        // Pengaman: cegah Admin menurunkan dirinya sendiri agar tidak terkunci dari panel admin
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak bisa mengubah role akun sendiri.');
        }

        $model = new UserModel();
        if (! $model->find($id)) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $model->update($id, ['role' => $role]);

        return redirect()->back()->with('success', 'Role diperbarui.');
    }

    /** Menghapus akun pengguna jika bukan akun sendiri & tidak memiliki riwayat pesanan (POST /admin/pengguna/{id}/hapus). */
    public function hapus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $model = new UserModel();
        $user  = $model->find($id);
        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $dipakai = (new PesananTokenModel())->where('user_id', $id)->countAllResults();
        if ($dipakai > 0) {
            return redirect()->back()->with('error', 'Pengguna tidak bisa dihapus karena masih memiliki ' . $dipakai . ' riwayat pesanan.');
        }

        $model->delete($id);

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna ' . $user['nama'] . ' berhasil dihapus.');
    }
}
