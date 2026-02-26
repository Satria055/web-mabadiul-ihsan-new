<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitialSetup extends Migration
{
    public function up()
    {
        // CATATAN: Tabel 'users' dan 'units' dihapus dari sini 
        // karena sudah ditangani oleh migration khusus.

        // 1. TABEL SETTINGS
        // Hapus dulu jika ada biar aman
        $this->forge->dropTable('settings', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 1, 'unsigned' => true, 'auto_increment' => true],
            'site_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 20],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100],
            'address' => ['type' => 'TEXT'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'link_whatsapp' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'link_instagram' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'link_facebook' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'link_tiktok' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'link_youtube' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'url_elearning' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'url_siakad' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('settings');

        // 2. TABEL LANDING_SECTIONS
        $this->forge->dropTable('landing_sections', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 1, 'unsigned' => true, 'auto_increment' => true],
            'hero_title' => ['type' => 'TEXT'],
            'hero_subtitle' => ['type' => 'TEXT'],
            'hero_video_url' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'hero_bg_image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'cta_title' => ['type' => 'VARCHAR', 'constraint' => 255],
            'cta_subtitle' => ['type' => 'TEXT'],
            'cta_btn_text' => ['type' => 'VARCHAR', 'constraint' => 50],
            'cta_btn_link' => ['type' => 'VARCHAR', 'constraint' => 255],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('landing_sections');

        // 3. TABEL STATS
        $this->forge->dropTable('stats', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'label' => ['type' => 'VARCHAR', 'constraint' => 100],
            'value' => ['type' => 'INT', 'constraint' => 11],
            'icon' => ['type' => 'VARCHAR', 'constraint' => 50],
            'suffix' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => '+'],
            'sort_order' => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('stats');

        // 4. TABEL PROGRAMS
        $this->forge->dropTable('programs', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category' => ['type' => 'ENUM', 'constraint' => ['formal', 'nonformal', 'pesantren']],
            'title' => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'TEXT'],
            'icon' => ['type' => 'VARCHAR', 'constraint' => 50],
            'features' => ['type' => 'TEXT'],
            'bg_style' => ['type' => 'ENUM', 'constraint' => ['light', 'dark'], 'default' => 'light'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('programs');

        // 5. TABEL POSTS (Update Lengkap)
        $this->forge->dropTable('posts', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title' => ['type' => 'VARCHAR', 'constraint' => 255],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 255],
            'category' => ['type' => 'VARCHAR', 'constraint' => 100],
            
            // Kolom Tambahan (Pindahkan kesini agar aman)
            'meta_description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            
            'content' => ['type' => 'LONGTEXT'],
            'thumbnail' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            
            // Kolom Tanggal Event & Publish
            'event_date' => ['type' => 'DATE', 'null' => true],
            'published_at' => ['type' => 'DATETIME', 'null' => true],

            'status' => ['type' => 'ENUM', 'constraint' => ['published', 'draft'], 'default' => 'published'],
            'views' => ['type' => 'INT', 'default' => 0],
            'author_id' => ['type' => 'INT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('posts', true);

        // 6. TABEL ACHIEVEMENTS
        $this->forge->dropTable('achievements', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title' => ['type' => 'VARCHAR', 'constraint' => 200],
            'description' => ['type' => 'TEXT'],
            'rank_badge' => ['type' => 'VARCHAR', 'constraint' => 100],
            'event_date' => ['type' => 'DATE'],
            'image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('achievements');

        // 7. TABEL PARTNERS
        $this->forge->dropTable('partners', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'logo' => ['type' => 'VARCHAR', 'constraint' => 255],
            'url' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('partners');

        // 8. TABEL ADMISSIONS
        $this->forge->dropTable('admissions', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'step_number' => ['type' => 'INT', 'constraint' => 2],
            'title' => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'TEXT'],
            'icon' => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('admissions');

        // 9. TABEL TESTIMONIALS
        $this->forge->dropTable('testimonials', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'role' => ['type' => 'VARCHAR', 'constraint' => 100],
            'content' => ['type' => 'TEXT'],
            'avatar' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('testimonials');
    }

    public function down()
    {
        // Gunakan parameter true agar tidak error "Unknown table"
        $this->forge->dropTable('testimonials', true);
        $this->forge->dropTable('admissions', true);
        $this->forge->dropTable('partners', true);
        $this->forge->dropTable('achievements', true);
        $this->forge->dropTable('posts', true);
        $this->forge->dropTable('programs', true);
        $this->forge->dropTable('stats', true);
        $this->forge->dropTable('landing_sections', true);
        $this->forge->dropTable('settings', true);
    }
}