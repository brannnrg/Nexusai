<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migrasi Tambahan: menambahkan kolom opsional `foto` ke tabel `produk_token`
 * untuk menyimpan nama file gambar produk yang diunggah ke `public/uploads/produk_token/`.
 */
class AddFotoToProdukToken extends Migration
{
    public function up()
    {
        $this->forge->addColumn('produk_token', [
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'stok',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('produk_token', 'foto');
    }
}
