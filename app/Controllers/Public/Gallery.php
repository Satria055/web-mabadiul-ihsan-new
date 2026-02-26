<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class Gallery extends BaseController
{
    public function index()
    {
        $data = $this->data;
        $data['title'] = "Galeri Kegiatan | " . ($data['site']['site_name'] ?? '');

        $model = new GalleryModel();
        $allGalleries = $model->orderBy('created_at', 'DESC')->findAll() ?? [];
        
        // Saring data, hanya kirim galeri yang file fisiknya BENAR-BENAR ADA ke publik.
        $validGalleries = [];
        foreach ($allGalleries as $g) {
            if (!empty($g['image']) && file_exists(FCPATH . 'uploads/gallery/' . $g['image'])) {
                $validGalleries[] = $g;
            }
        }
        
        $data['galleries'] = $validGalleries;
        
        // Kategori diambil dari data yang valid saja, meminimalisir tombol kosong
        $data['categories'] = array_unique(array_column($validGalleries, 'category'));

        return view('public/gallery/index', $data);
    }
}