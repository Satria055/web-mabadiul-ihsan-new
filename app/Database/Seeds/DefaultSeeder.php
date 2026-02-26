<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DefaultSeeder extends Seeder
{
    public function run()
    {
        // 1. User Admin (Password: admin123)
        $this->db->table('users')->insert([
            'username' => 'admin',
            'email'    => 'admin@mabadiulihsan.sch.id',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'name'     => 'Administrator',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // 2. Settings
        $this->db->table('settings')->insert([
            'site_name' => "Mabadi'ul Ihsan",
            'phone' => '(0333) 123-4567',
            'email' => 'info@mabadiulihsan.sch.id',
            'address' => 'Jl. KH. Ahmad Qusyairi, Banyuwangi',
            'link_whatsapp' => 'https://wa.me/62812345678',
        ]);

        // 3. Landing Section
        $this->db->table('landing_sections')->insert([
            'hero_title' => 'Menyatukan Tradisi Pesantren & Pendidikan Modern',
            'hero_subtitle' => 'Mencetak generasi terbaik yang siap melangkah menuju masa depan.',
            'hero_video_url' => 'assets/videos/hero.mp4',
            'cta_title' => "Mari Bergabung Menjadi Bagian Keluarga Besar Mabadi'ul Ihsan",
            'cta_subtitle' => 'Wujudkan cita-cita buah hati Anda bersama kami.',
            'cta_btn_text' => 'DAFTAR SEKARANG',
            'cta_btn_link' => '#',
        ]);

        // 4. Stats
        $dataStats = [
            ['label' => 'Peserta Didik', 'value' => 1250, 'icon' => 'ph-users-three', 'suffix' => '+'],
            ['label' => 'Guru & Staff', 'value' => 85, 'icon' => 'ph-chalkboard-teacher', 'suffix' => ''],
            ['label' => 'Penghargaan', 'value' => 120, 'icon' => 'ph-trophy', 'suffix' => '+'],
        ];
        $this->db->table('stats')->insertBatch($dataStats);

        // 5. Steps Admission
        $dataSteps = [
            ['step_number' => 1, 'title' => 'Isi Formulir', 'description' => 'Lengkapi data diri secara online.', 'icon' => 'ph-note-pencil'],
            ['step_number' => 2, 'title' => 'Verifikasi', 'description' => 'Serahkan berkas dan tes.', 'icon' => 'ph-files'],
            ['step_number' => 3, 'title' => 'Pengumuman', 'description' => 'Lihat hasil seleksi.', 'icon' => 'ph-megaphone'],
            ['step_number' => 4, 'title' => 'Daftar Ulang', 'description' => 'Pembayaran administrasi.', 'icon' => 'ph-check-circle'],
        ];
        $this->db->table('admissions')->insertBatch($dataSteps);
    }
}