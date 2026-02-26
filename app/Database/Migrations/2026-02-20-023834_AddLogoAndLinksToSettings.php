<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLogoAndLinksToSettings extends Migration
{
    public function up()
    {
        $fields = [
            'site_logo' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'url_registration' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'url_brochure' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ];
        $this->forge->addColumn('settings', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('settings', ['site_logo', 'url_registration', 'url_brochure']);
    }
}