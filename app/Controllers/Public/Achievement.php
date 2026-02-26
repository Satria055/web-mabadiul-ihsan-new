<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\AchievementModel;

class Achievement extends BaseController
{
    public function index()
    {
        $data = $this->data;
        $data['title'] = "Prestasi Santri | " . ($data['site']['site_name'] ?? '');

        $model = new AchievementModel();
        // Ambil semua prestasi, urutkan dari terbaru
        $data['achievements'] = $model->orderBy('event_date', 'DESC')->findAll();

        return view('public/achievement/index', $data);
    }
}