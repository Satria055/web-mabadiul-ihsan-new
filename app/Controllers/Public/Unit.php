<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\UnitModel;

class Unit extends BaseController
{
    protected $unitModel;

    public function __construct()
    {
        $this->unitModel = new UnitModel();
    }

    public function index()
    {
        $data = $this->data; 
        $data['title'] = "Lembaga Pendidikan | " . ($data['site']['site_name'] ?? '');
        
        // Cukup panggil data secara utuh, filter akan ditangani Alpine.js di View
        $data['units'] = $this->unitModel->orderBy('id', 'ASC')->findAll() ?? [];

        return view('public/unit/index', $data);
    }

    public function detail($slug)
    {
        $data = $this->data;
        $unit = $this->unitModel->where('slug', $slug)->first();

        if($unit && is_object($unit)) $unit = (array) $unit;

        if (!$unit) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Unit pendidikan tidak ditemukan.");
        }

        $data['title'] = ($unit['name'] ?? 'Detail Unit') . " | " . ($data['site']['site_name'] ?? '');
        $data['unit'] = $unit;
        
        // Optimasi query acak standar CI4
        $data['other_units'] = $this->unitModel->where('id !=', $unit['id'])
                                                ->orderBy('id', 'RANDOM')
                                                ->limit(5)
                                                ->findAll();

        return view('public/unit/detail', $data);
    }
}