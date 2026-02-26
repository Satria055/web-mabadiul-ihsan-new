<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLinkSiakadToUnits extends Migration
{
    public function up()
    {
        $this->forge->addColumn('units', [
            'link_siakad' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'slug' // Menempatkan kolom setelah kolom slug
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('units', 'link_siakad');
    }
}