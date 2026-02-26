<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\PageModel;

class Page extends BaseController
{
    protected $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
    }

    public function detail($slug)
    {
        $data = $this->data; // Ambil data global (header/footer)

        // 1. Cari Halaman berdasarkan Slug
        $page = $this->pageModel->where('slug', $slug)->first();

        if (!$page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Halaman tidak ditemukan.");
        }

        $data['title'] = $page['title'] . " | " . ($data['site']['site_name'] ?? '');
        $data['page']  = $page;

        // 2. Ambil Daftar Semua Halaman untuk Sidebar Menu
        // Agar pengunjung bisa pindah dari "Visi Misi" ke "Sejarah" dengan mudah
        $data['menu_pages'] = $this->pageModel->findAll();

        return view('public/page/detail', $data);
    }
}