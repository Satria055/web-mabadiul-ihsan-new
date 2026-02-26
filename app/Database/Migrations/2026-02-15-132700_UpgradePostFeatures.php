<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpgradePostFeatures extends Migration
{
    public function up()
    {
        // 1. Buat Tabel Kategori
        $this->forge->dropTable('categories', true);
        
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('categories');

        // Isi Kategori Default
        $this->db->table('categories')->insertBatch([
            ['name' => 'Berita', 'slug' => 'berita', 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Artikel', 'slug' => 'artikel', 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Pengumuman', 'slug' => 'pengumuman', 'created_at' => date('Y-m-d H:i:s')],
        ]);

        // BAGIAN ADD COLUMN KE POSTS SUDAH DIHAPUS 
        // KARENA SUDAH PINDAH KE INITIALSETUP.PHP
    }

    public function down()
    {
        $this->forge->dropTable('categories', true);
    }
}