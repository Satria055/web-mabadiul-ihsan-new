<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUnitsTable extends Migration
{
    public function up()
    {
        $this->forge->dropTable('units', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 100],
            'type' => ['type' => 'ENUM', 'constraint' => ['formal', 'non-formal'], 'default' => 'formal'],
            
            'headmaster_name' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'headmaster_photo' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'default-head.jpg'],
            'logo' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'default-logo.png'],
            'hero_image' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'default-hero.jpg'],
            
            'description' => ['type' => 'LONGTEXT', 'null' => true], 
            'facilities' => ['type' => 'TEXT', 'null' => true],
            
            'meta_description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('units');
    }

    public function down()
    {
        $this->forge->dropTable('units', true);
    }
}