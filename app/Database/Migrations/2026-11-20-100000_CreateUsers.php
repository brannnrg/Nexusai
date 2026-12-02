<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migrasi Tabel 1: `users`
 * Menyimpan data akun pengguna untuk autentikasi login dan pemisahan role ('admin' / 'user').
 */
class CreateUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'password' => [
                // Panjang 255 untuk menampung hash bcrypt dari password_hash()
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'role' => [
                // Nilai default 'user' untuk memastikan akun baru tidak otomatis menjadi admin
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => 'user',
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
        $this->forge->addKey('id', true);       // Primary key
        $this->forge->addUniqueKey('email');    // Email wajib unik per akun
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
