<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Super Admin',
                'username'   => 'admin',
                // Password harus di-hash agar bisa login
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'email'      => 'admin@mabadiulihsan.sch.id',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];

        // Pastikan nama tabel sesuai dengan tabel user anda (biasanya 'users')
        $this->db->table('users')->insertBatch($data);
    }
}