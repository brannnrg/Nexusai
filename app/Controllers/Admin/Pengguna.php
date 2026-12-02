<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

/**
 * Admin\Pengguna — Controller manajemen hak akses pengguna (khusus role Admin).
 *
 * Memungkinkan Admin mengubah peran akun lain antara 'admin' dan 'user',
 * dengan pengaman agar Admin tidak dapat menurunkan role akun miliknya sendiri.
 */
class Pengguna extends BaseController
{
    protected $helpers = ['form'];

    /** Menampilkan tabel seluruh pengguna terdaftar beserta pengubah role. */
    public function index()
    {
        return view('admin/pengguna/index', [
            'title' => 'Kelola Pengguna - NexusAI Token Store',
            'users' => (new UserModel())->orderBy('id', 'ASC')->findAll(),
        ]);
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
}
