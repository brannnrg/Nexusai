<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Profil — Controller pengelolaan akun pribadi (Ubah Nama & Ganti Password).
 * Dapat diakses oleh seluruh pengguna yang sudah login (User maupun Admin).
 */
class Profil extends BaseController
{
    /** Menampilkan halaman profil & pengaturan keamanan akun. */
    public function index()
    {
        $user = (new UserModel())->find((int) session()->get('user_id'));
        if (! $user) {
            return redirect()->to('/logout');
        }

        return view('profil/index', [
            'title' => 'Profil Akun - NexusAI Token Store',
            'user'  => $user,
        ]);
    }

    /** Memperbarui nama tampilan akun (POST /profil/update) & menyinkronkan session. */
    public function update()
    {
        $nama = trim((string) $this->request->getPost('nama'));
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
            return redirect()->back()->withInput()
                ->with('error', 'Nama lengkap harus antara 3 hingga 100 karakter.');
        }

        $userId = (int) session()->get('user_id');
        (new UserModel())->update($userId, ['nama' => $nama]);
        session()->set('nama', $nama);

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    /** Memverifikasi password lama dan memperbarui password akun (POST /profil/password). */
    public function password()
    {
        $lama       = (string) $this->request->getPost('password_lama');
        $baru       = (string) $this->request->getPost('password_baru');
        $konfirmasi = (string) $this->request->getPost('password_konfirmasi');

        $userId = (int) session()->get('user_id');
        $model  = new UserModel();
        $user   = $model->find($userId);

        if (! $user || ! password_verify($lama, $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        if (mb_strlen($baru) < 8) {
            return redirect()->back()->with('error', 'Password baru minimal 8 karakter.');
        }

        if ($baru !== $konfirmasi) {
            return redirect()->back()->with('error', 'Konfirmasi password baru tidak cocok.');
        }

        // UserModel->beforeUpdate otomatis melakukan bcrypt hashing
        $model->update($userId, ['password' => $baru]);

        return redirect()->to('/profil')->with('success', 'Password berhasil diperbarui.');
    }
}
