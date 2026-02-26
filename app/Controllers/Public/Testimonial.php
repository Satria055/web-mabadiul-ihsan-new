<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\TestimonialModel;

class Testimonial extends BaseController
{
    public function index()
    {
        $data = $this->data;
        $data['title'] = "Kata Mereka | " . ($data['site']['site_name'] ?? '');

        $model = new TestimonialModel();
        // Mengambil semua testimoni, urutkan dari yang terbaru
        $data['testimonials'] = $model->orderBy('id', 'DESC')->findAll();

        return view('public/testimonial/index', $data);
    }
}