<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'Tentang Kami',
                'slug'  => 'tentang-kami',
                'content' => '<p>Mabadiul Ihsan adalah lembaga pendidikan Islam yang berdiri sejak...</p>',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Visi & Misi',
                'slug'  => 'visi-misi',
                'content' => '<h3>Visi</h3><p>Terwujudnya generasi qurani...</p><h3>Misi</h3><ul><li>Menyelenggarakan pendidikan...</li></ul>',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Sambutan Pimpinan',
                'slug'  => 'sambutan-pimpinan',
                'content' => '<p>Assalamualaikum Wr. Wb...</p>',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Sejarah Yayasan',
                'slug'  => 'sejarah',
                'content' => '<p>Berawal dari...</p>',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('pages')->insertBatch($data);
    }
}