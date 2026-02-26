<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\PartnerModel;

class Partner extends BaseController
{
    public function index()
    {
        $data = $this->data;
        $data['title'] = "Kemitraan & Kerjasama | " . ($data['site']['site_name'] ?? '');

        $model = new PartnerModel();
        $data['partners'] = $model->findAll();

        return view('public/partner/index', $data);
    }
}