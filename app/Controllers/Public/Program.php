<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\ProgramModel;

class Program extends BaseController
{
    public function index()
    {
        $data = $this->data; // Membawa pengaturan global (site & navbar)
        $data['title'] = "Program Unggulan | " . ($data['site']['site_name'] ?? '');

        $model = new ProgramModel();
        // Mengambil semua data program dari database
        $data['programs'] = $model->findAll();

        return view('public/program/index', $data);
    }
}