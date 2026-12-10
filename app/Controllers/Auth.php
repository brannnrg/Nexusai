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

    /**
     * Menghasilkan gambar CAPTCHA dinamis (SVG 200x56) dan menyimpan kodenya di session.
     *
     * Menggunakan karakter tanpa ambiguitas (tanpa 0/O, 1/I/L) + garis kurva & titik noise
     * agar mudah dibaca manusia namun sulit dibaca bot/OCR sederhana, serta tidak bergantung
     * pada ekstensi php-gd/font sistem di server.
     */
    public function captcha()
    {
        $charset = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $length  = 5;
        $code    = '';
        $maxIdx  = strlen($charset) - 1;

        for ($i = 0; $i < $length; $i++) {
            $code .= $charset[random_int(0, $maxIdx)];
        }

        // Simpan kode CAPTCHA + masa berlaku 5 menit di session (sekali pakai)
        session()->set([
            'captcha_code'    => $code,
            'captcha_expires' => time() + 300,
        ]);

        // Bangun elemen noise (garis kurva acak + titik acak)
        $noiseLines = '';
        $lineColors = ['#52525B', '#71717A', '#3F3F46', '#A1A1AA'];
        for ($i = 0; $i < 5; $i++) {
            $x1 = random_int(0, 30);
            $y1 = random_int(6, 50);
            $cx = random_int(50, 150);
            $cy = random_int(0, 56);
            $x2 = random_int(170, 200);
            $y2 = random_int(6, 50);
            $col = $lineColors[$i % count($lineColors)];
            $noiseLines .= sprintf(
                '<path d="M%d %d Q%d %d %d %d" stroke="%s" stroke-width="1.4" fill="none" opacity="0.65"/>',
                $x1,
                $y1,
                $cx,
                $cy,
                $x2,
                $y2,
                $col
            );
        }

        $noiseDots = '';
        for ($i = 0; $i < 28; $i++) {
            $dx = random_int(4, 196);
            $dy = random_int(4, 52);
            $dr = random_int(1, 2);
            $noiseDots .= sprintf(
                '<circle cx="%d" cy="%d" r="%d" fill="#A1A1AA" opacity="0.35"/>',
                $dx,
                $dy,
                $dr
            );
        }

        // Bangun 5 karakter CAPTCHA dengan rotasi, posisi Y, dan ukuran bervariasi
        $charsSvg   = '';
        $charColors = ['#FAFAFA', '#E4E4E7', '#F4F4F5', '#D4D4D8', '#FFFFFF'];
        for ($i = 0; $i < $length; $i++) {
            $ch   = $code[$i];
            $x    = 26 + ($i * 35) + random_int(-3, 3);
            $y    = random_int(35, 43);
            $rot  = random_int(-18, 18);
            $size = random_int(24, 29);
            $col  = $charColors[$i % count($charColors)];
            $charsSvg .= sprintf(
                '<text x="%d" y="%d" fill="%s" font-family="JetBrains Mono, Consolas, monospace" font-size="%d" font-weight="700" transform="rotate(%d %d %d)">%s</text>',
                $x,
                $y,
                $col,
                $size,
                $rot,
                $x,
                $y,
                $ch
            );
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="200" height="56" viewBox="0 0 200 56">
  <rect width="200" height="56" rx="8" fill="#18181B"/>
  <path d="M0 18 H200 M0 38 H200 M50 0 V56 M100 0 V56 M150 0 V56" stroke="#27272A" stroke-width="1"/>
  {$noiseDots}
  {$noiseLines}
  {$charsSvg}
</svg>
SVG;

        return $this->response
            ->setHeader('Content-Type', 'image/svg+xml')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache')
            ->setBody($svg);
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

        // 2. Validasi format email, keberadaan password, dan kode CAPTCHA sebelum mengakses database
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
            'captcha' => [
                'label'  => 'Kode CAPTCHA',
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

        // 2b. Verifikasi kode CAPTCHA dari session (sekali pakai untuk cegah replay attack)
        $inputCaptcha   = strtoupper(trim((string) $this->request->getPost('captcha')));
        $sessionCaptcha = (string) session()->get('captcha_code');
        $captchaExpires = (int) session()->get('captcha_expires');
        session()->remove(['captcha_code', 'captcha_expires']);

        if ($sessionCaptcha === '' || time() > $captchaExpires || ! hash_equals($sessionCaptcha, $inputCaptcha)) {
            return redirect()->to('/login')->withInput()
                ->with('error', 'Kode CAPTCHA salah atau kedaluwarsa. Silakan masukkan kode baru.');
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
            'captcha' => [
                'label'  => 'Kode CAPTCHA',
                'rules'  => 'required',
                'errors' => $pesan,
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Verifikasi kode CAPTCHA sekali pakai agar bot tidak bisa spam pendaftaran
        $inputCaptcha   = strtoupper(trim((string) $this->request->getPost('captcha')));
        $sessionCaptcha = (string) session()->get('captcha_code');
        $captchaExpires = (int) session()->get('captcha_expires');
        session()->remove(['captcha_code', 'captcha_expires']);

        if ($sessionCaptcha === '' || time() > $captchaExpires || ! hash_equals($sessionCaptcha, $inputCaptcha)) {
            return redirect()->back()->withInput()
                ->with('error', 'Kode CAPTCHA salah atau kedaluwarsa. Silakan masukkan kode baru.');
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
