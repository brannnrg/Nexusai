<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migrasi Tabel 3: `produk_token`
 * Menyimpan daftar paket API Token AI beserta kuota, harga (IDR), stok lisensi,
 * serta kolom `deleted_at` untuk mendukung mekanisme Soft Delete.
 */
class CreateProdukToken extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kategori_id' => [
                // Foreign key yang merujuk ke tabel kategori_token.id
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'kode_token' => [
                // Kode SKU/identifier unik setiap paket token (contoh: CLD-FBL52-MAX)
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'unique'     => true,
            ],
            'nama_paket' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'kuota_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
            ],
            'harga' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'stok' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                // Digunakan oleh CodeIgniter Soft Deletes agar data tidak hilang permanen
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        // Relasi FK: ON UPDATE CASCADE, ON DELETE RESTRICT (cegah kategori dihapus jika masih punya produk)
        $this->forge->addForeignKey('kategori_id', 'kategori_token', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('produk_token');
    }

    public function down()
    {
        $this->forge->dropTable('produk_token');
    }
}
