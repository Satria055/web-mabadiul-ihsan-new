<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run()
    {
        // 1. Bersihkan tabel agar data bersih (Reset ID)
        $this->db->table('units')->truncate();

        $data = [
            // --- PENDIDIKAN FORMAL ---
            [
                'name' => 'SMP Unggulan',
                'slug' => 'smp-unggulan',
                'type' => 'formal',
                'headmaster_name' => 'Ustadz Fulan, S.Pd.I',
                'headmaster_photo' => 'default-head.jpg',
                'logo' => 'default-logo.png',
                'hero_image' => 'default-hero.jpg',
                'description' => '<p>SMP Unggulan Mabadiul Ihsan memadukan kurikulum nasional dengan nilai-nilai pesantren untuk membentuk karakter siswa yang berakhlak mulia dan berwawasan luas.</p>',
                'facilities' => '<ul><li>Ruang Kelas AC</li><li>Laboratorium Komputer</li><li>Perpustakaan Digital</li></ul>',
                'meta_description' => 'SMP Unggulan berbasis pesantren terbaik.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'SMA Terpadu',
                'slug' => 'sma-terpadu',
                'type' => 'formal',
                'headmaster_name' => 'Ustadz Ahmad, M.Pd',
                'headmaster_photo' => 'default-head.jpg',
                'logo' => 'default-logo.png',
                'hero_image' => 'default-hero.jpg',
                'description' => '<p>SMA Terpadu mencetak lulusan yang berintelektual tinggi, siap masuk perguruan tinggi negeri, dan memiliki bekal ilmu agama yang mumpuni.</p>',
                'facilities' => '<ul><li>Lab IPA Lengkap</li><li>Asrama Putra/Putri</li><li>Lapangan Olahraga</li></ul>',
                'meta_description' => 'SMA Terpadu dengan program unggulan masuk PTN.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // --- PENDIDIKAN NON-FORMAL ---
            [
                'name' => 'Madrasah Diniyah',
                'slug' => 'madrasah-diniyah',
                'type' => 'non-formal',
                'headmaster_name' => 'KH. Abdullah',
                'headmaster_photo' => 'default-head.jpg',
                'logo' => 'default-logo.png',
                'hero_image' => 'default-hero.jpg',
                'description' => '<p>Pendidikan agama intensif yang mengkaji kitab-kitab kuning (Turats) dengan metode sorogan dan bandongan khas pesantren salaf.</p>',
                'facilities' => '<ul><li>Masjid Jami</li><li>Aula Kajian Kitab</li><li>Asrama Santri</li></ul>',
                'meta_description' => 'Madrasah Diniyah Salafiyah.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Tahfidzul Quran',
                'slug' => 'tahfidz',
                'type' => 'non-formal',
                'headmaster_name' => 'Ustadz Hafiz Al-Hafidz',
                'headmaster_photo' => 'default-head.jpg',
                'logo' => 'default-logo.png',
                'hero_image' => 'default-hero.jpg',
                'description' => '<p>Program khusus menghafal Al-Quran 30 Juz dengan metode mutqin, sanad bersambung, dan bimbingan intensif 24 jam.</p>',
                'facilities' => '<ul><li>Ruang Halaqah</li><li>Sound System</li><li>Karantina Tahfidz</li></ul>',
                'meta_description' => 'Program Tahfidz Quran 30 Juz bersanad.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // 2. Insert Data
        $this->db->table('units')->insertBatch($data);
    }
}