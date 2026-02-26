<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Mengambil Statistik Sederhana untuk Widget
        $countPosts = $db->table('posts')->countAll();
        $countAchievements = $db->table('achievements')->countAll();
        $countPartners = $db->table('partners')->countAll();
        
        // PERBAIKAN: Menambahkan query untuk menghitung total pesan masuk
        $countMessages = $db->table('messages')->countAll();

        $lastUser = $db->table('users')
                       ->orderBy('last_login', 'DESC')
                       ->limit(1)
                       ->get()
                       ->getRowArray();

        $data = [
            'title' => 'Dashboard Utama',
            'stats' => [
                'posts' => $countPosts,
                'achievements' => $countAchievements,
                'partners' => $countPartners,
                'messages' => $countMessages // Mengirim data ke view
            ],
            'last_login' => ($lastUser && isset($lastUser['last_login'])) ? $lastUser['last_login'] : '-'
        ];

        return view('admin/dashboard/index', $data);
    }
}