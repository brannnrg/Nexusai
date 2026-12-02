<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Auth — Controller untuk autentikasi pengguna (Login, Register, dan Logout).
 *
 * Menerapkan praktik keamanan standar:
 * - Rate limiting / Throttling (maks. 5 percobaan login per menit per IP) untuk cegah brute-force.
 * - Validasi input terpusat di sisi server.
 * - Verifikasi hash bcrypt via password_verify() dengan pesan error seragam (anti user-enumeration).
 * - Regenerasi ID sesi setelah login untuk mencegah serangan session fixation.
 */
class Auth extends BaseController
{
    protected $helpers = ['form'];

    /** Menampilkan halaman form login (layout split-screen editorial). */
    public function login()
    {
        return view('auth/login', [
            'title' => 'Login - NexusAI Token Store',
        ]);
    }

    /** Memproses upaya login pengguna dari form POST /login. */
    public function attempt()
    {
        // 1. Batasi percobaan login: maks 5 kali per menit per alamat IP (proteksi brute-force)
        $throttler = service('throttler');
        $ipKey     = 'login_' . str_replace([':', '.'], '_', $this->request->getIPAddress());
        if ($throttler->check($ipKey, 5, MINUTE) === false) {
            return redirect()->to('/login')->withInput()
                ->with('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . $throttler->getTokenTime() . ' detik.');
        }

        // 2. Validasi format email dan keberadaan password sebelum mengakses database
        $rules = [
            'email' => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => '{field} wajib diisi.',
                    'valid_email' => 'Format {field} tidak valid.',
                ],
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/login')->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // 3. Cari user berdasarkan email lalu cocokkan password terhadap hash bcrypt di database
        $user = (new UserModel())->where('email', $this->request->getPost('email'))->first();

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            // Gunakan pesan error yang SAMA agar penyerang tidak tahu apakah email terdaftar atau tidak
            return redirect()->to('/login')->withInput()
                ->with('error', 'Email atau password salah.');
        }

        // 4. Login sukses: regenerasi session ID (cegah session fixation) & simpan profil ringkas ke session
        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'nama'      => $user['nama'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ]);

        // Arahkan kembali ke halaman tujuan sebelumnya (jika datang dari AuthFilter) atau default ke /dashboard
        $tujuan = session()->get('url_tujuan') ?? '/dashboard';
        session()->remove('url_tujuan');

        return redirect()->to($tujuan)->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    /** Menampilkan halaman pendaftaran akun baru. */
    public function register()
    {
        return view('auth/register', [
            'title' => 'Daftar Akun - NexusAI Token Store',
        ]);
    }

    /** Memvalidasi dan menyimpan akun pelanggan baru ke tabel `users`. */
    public function store()
    {
        $pesan = [
            'required'    => '{field} wajib diisi.',
            'min_length'  => '{field} minimal {param} karakter.',
            'max_length'  => '{field} maksimal {param} karakter.',
            'valid_email' => 'Format {field} tidak valid.',
            'is_unique'   => '{field} sudah terdaftar.',
            'matches'     => 'Konfirmasi password tidak cocok.',
        ];

        $rules = [
            'nama' => [
                'label'  => 'Nama lengkap',
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => $pesan,
            ],
            'email' => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => $pesan,
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => 'required|min_length[8]',
                'errors' => $pesan,
            ],
            'password_confirm' => [
                'label'  => 'Ulangi password',
                'rules'  => 'required|matches[password]',
                'errors' => $pesan,
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Password otomatis di-hash oleh callback beforeInsert di UserModel
        (new UserModel())->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            // Keamanan: role selalu dipaksa 'user' di sisi server (cegah privilege escalation)
            'role'     => 'user',
        ]);

        return redirect()->to('/login')->with('success', 'Akun dibuat. Silakan login.');
    }

    /** Mengakhiri sesi pengguna (POST /logout) dan mengembalikan ke halaman login. */
    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
