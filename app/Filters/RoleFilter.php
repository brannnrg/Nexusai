<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * RoleFilter — Middleware Role-Based Access Control (RBAC).
 *
 * Digunakan pada konfigurasi rute dengan format 'role:admin' atau 'role:admin,staff'.
 * Memeriksa apakah role pengguna di session termasuk dalam daftar role yang diizinkan.
 * Jika tidak cocok, server mengembalikan status HTTP 403 (Forbidden) beserta halaman error 403.
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Ambil role aktif dari session pengguna yang sedang login
        $roleUser = session()->get('role');

        // Bandingkan secara ketat (strict comparison) dengan daftar role pada parameter rute
        if (! in_array($roleUser, $arguments ?? [], true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada pemrosesan tambahan setelah response dibentuk
    }
}
