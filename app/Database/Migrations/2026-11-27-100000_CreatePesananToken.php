<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migrasi Tabel 4: `pesanan_token`
 * Menyimpan transaksi pemesanan paket token oleh user, status persetujuan Admin,
 * serta API key voucher yang diterbitkan setelah pesanan berstatus `selesai`.
 */
class CreatePesananToken extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_invoice' => [
                // Nomor referensi transaksi unik (contoh: INV-20261127-A1B2C3)
                'type'       => 'VARCHAR',
                'constraint' => 32,
                'unique'     => true,
            ],
            'user_id' => [
                // Relasi ke tabel users.id (pemesan)
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'produk_id' => [
                // Relasi ke tabel produk_token.id (paket yang dipesan)
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'jumlah' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 1,
            ],
            'harga_satuan' => [
                // Snapshot harga saat transaksi dibuat agar tidak berubah bila harga produk diedit
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'total_harga' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'status' => [
                // Siklus hidup pesanan: pending -> selesai (terbit API key) atau batal (stok dikembalikan)
                'type'       => 'ENUM',
                'constraint' => ['pending', 'selesai', 'batal'],
                'default'    => 'pending',
            ],
            'api_key_voucher' => [
                // Diisi otomatis ketika Admin menyetujui pesanan (format: nx_live_...)
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'null'       => true,
            ],
            'catatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk_token', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('pesanan_token');
    }

    public function down()
    {
        $this->forge->dropTable('pesanan_token');
    }
}
