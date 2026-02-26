<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLandingFeaturesTables extends Migration
{
    public function up()
    {
        // 1. Pengecekan cerdas untuk kolom statistik agar tidak bentrok jika sudah ada
        $fields = [];
        if (!$this->db->fieldExists('stat_students', 'landing_sections')) {
            $fields['stat_students'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0];
        }
        if (!$this->db->fieldExists('stat_teachers', 'landing_sections')) {
            $fields['stat_teachers'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0];
        }
        if (!$this->db->fieldExists('stat_awards', 'landing_sections')) {
            $fields['stat_awards'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0];
        }
        if (!$this->db->fieldExists('stat_years', 'landing_sections')) {
            $fields['stat_years'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0];
        }

        if (!empty($fields)) {
            $this->forge->addColumn('landing_sections', $fields);
        }

        // 2. Hapus tabel programs jika sudah ada, lalu buat baru
        $this->forge->dropTable('programs', true);
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'icon' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'ph-star',
            ],
            'features' => [
                'type' => 'JSON',
                'null' => true,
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
        $this->forge->createTable('programs');

        // 3. Hapus tabel testimonials jika sudah ada, lalu buat baru
        $this->forge->dropTable('testimonials', true);
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'content' => [
                'type' => 'TEXT',
            ],
            'avatar' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'default'    => 'default-avatar.png',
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
        $this->forge->createTable('testimonials');
    }

    public function down()
    {
        // Pengecekan saat rollback agar aman
        if ($this->db->fieldExists('stat_students', 'landing_sections')) {
            $this->forge->dropColumn('landing_sections', ['stat_students', 'stat_teachers', 'stat_awards', 'stat_years']);
        }
        $this->forge->dropTable('programs', true);
        $this->forge->dropTable('testimonials', true);
    }
}