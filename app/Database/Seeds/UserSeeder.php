<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $model = new UserModel();

        // PERHATIAN: Jangan pakai insertBatch() di sini karena insertBatch()
        // melewati callback beforeInsert, sehingga password tidak ter-hash.
        $akun = [
            [
                'nama'     => 'Admin NexusAI',
                'email'    => 'admin@kampus.test',
                'password' => 'admin123',
                'role'     => 'admin',
            ],
            [
                'nama'     => 'Budi Mahasiswa',
                'email'    => 'budi@kampus.test',
                'password' => 'budi12345',
                'role'     => 'user',
            ],
            [
                'nama'     => 'Sari Dewi',
                'email'    => 'sari@kampus.test',
                'password' => 'sari12345',
                'role'     => 'user',
            ],
        ];

        foreach ($akun as $a) {
            $model->insert($a);
        }
    }
}
