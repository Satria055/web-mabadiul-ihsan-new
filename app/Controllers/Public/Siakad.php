<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\UnitModel;

class Siakad extends BaseController
{
    public function index()
    {
        $data = $this->data;
        $data['title'] = "Portal SIAKAD | " . ($data['site']['site_name'] ?? '');

        $unitModel = new UnitModel();
        
        // Mengambil unit yang link_siakad-nya sudah diisi oleh admin
        $data['siakad_units'] = $unitModel->where('link_siakad !=', '')
                                          ->where('link_siakad IS NOT NULL')
                                          ->orderBy('id', 'ASC') //Diurutkan berdasarkan ID, bukan level
                                          ->findAll();

        return view('public/siakad/index', $data);
    }
}