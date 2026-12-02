<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * UserModel — Representasi tabel `users` untuk autentikasi dan manajemen hak akses (RBAC).
 *
 * Dilengkapi callback `beforeInsert` dan `beforeUpdate` agar setiap password yang masuk
 * otomatis di-hash menggunakan algoritma bcrypt (PASSWORD_DEFAULT) sebelum disimpan ke MySQL.
 */
class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Daftar kolom yang diizinkan untuk mass-assignment.
    // Catatan keamanan: 'role' hanya boleh diisi oleh Seeder atau Admin, BUKAN dari input form register.
    protected $allowedFields = ['nama', 'email', 'password', 'role'];

    // Otomatis mengisi kolom created_at dan updated_at
    protected $useTimestamps = true;

    // Hook model: jalankan hashPassword() setiap kali data baru dimasukkan atau diperbarui
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Mengubah password plaintext menjadi hash aman (bcrypt) sebelum query dieksekusi.
     */
    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }

        return $data;
    }
}
