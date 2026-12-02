<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AuthFilter — Middleware untuk melindungi halaman yang mewajibkan login.
 *
 * Jika pengunjung belum memiliki sesi 'logged_in', URL yang dituju disimpan
 * sementara ke session ('url_tujuan') agar setelah berhasil login pengguna
 * otomatis diarahkan kembali ke halaman tersebut.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Tolak akses bila flag sesi logged_in belum bernilai true
        if (! session()->get('logged_in')) {
            // Simpan URL tujuan agar UX login lebih mulus (post-login redirect)
            session()->set('url_tujuan', current_url());

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada pemrosesan tambahan setelah controller dieksekusi
    }
}
