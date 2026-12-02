<?php

namespace App\Database\Seeds;

use App\Models\PesananTokenModel;
use App\Models\ProdukTokenModel;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class PesananTokenSeeder extends Seeder
{
    public function run()
    {
        $pesananModel = new PesananTokenModel();
        if ($pesananModel->countAllResults() > 0) {
            return;
        }

        $budi = (new UserModel())->where('email', 'budi@kampus.test')->first();
        $sari = (new UserModel())->where('email', 'sari@kampus.test')->first();
        $produkRows = (new ProdukTokenModel())->orderBy('id', 'ASC')->findAll(5);

        if (! $budi || empty($produkRows)) {
            return;
        }

        $p1 = $produkRows[0];
        $p2 = $produkRows[1] ?? $p1;
        $p3 = $produkRows[2] ?? $p1;

        $samples = [
            [
                'kode_invoice'    => 'INV-20261125-A1B2C3',
                'user_id'         => (int) $budi['id'],
                'produk_id'       => (int) $p1['id'],
                'jumlah'          => 1,
                'harga_satuan'    => (int) $p1['harga'],
                'total_harga'     => (int) $p1['harga'],
                'status'          => 'selesai',
                'api_key_voucher' => PesananTokenModel::generateVoucherKey(),
                'catatan'         => 'Integrasi asisten coding tugas akhir',
            ],
            [
                'kode_invoice'    => 'INV-20261126-D4E5F6',
                'user_id'         => (int) ($sari['id'] ?? $budi['id']),
                'produk_id'       => (int) $p2['id'],
                'jumlah'          => 2,
                'harga_satuan'    => (int) $p2['harga'],
                'total_harga'     => (int) $p2['harga'] * 2,
                'status'          => 'selesai',
                'api_key_voucher' => PesananTokenModel::generateVoucherKey(),
                'catatan'         => 'Eksperimen benchmark multi-agent',
            ],
            [
                'kode_invoice'    => 'INV-20261127-G7H8J9',
                'user_id'         => (int) $budi['id'],
                'produk_id'       => (int) $p3['id'],
                'jumlah'          => 1,
                'harga_satuan'    => (int) $p3['harga'],
                'total_harga'     => (int) $p3['harga'],
                'status'          => 'pending',
                'api_key_voucher' => null,
                'catatan'         => 'Deployment demo UAS WebDev 2',
            ],
        ];

        foreach ($samples as $row) {
            $pesananModel->insert($row);
        }
    }
}
