<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PageModel;

class Page extends BaseController
{
    protected $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Halaman Profil',
            'pages' => $this->pageModel->findAll()
        ];
        return view('admin/page/index', $data);
    }

    public function edit($id)
    {
        $page = $this->pageModel->find($id);
        if (!$page) return redirect()->to('admin/page');

        $data = [
            'title' => 'Edit Halaman: ' . $page['title'],
            'page' => $page,
            'validation' => \Config\Services::validation()
        ];
        return view('admin/page/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'title' => 'required',
            'content' => 'required'
        ])) {
            return redirect()->back()->withInput();
        }

        $this->pageModel->update($id, [
            'title' => $this->request->getPost('title'),
            // Slug sengaja tidak diupdate agar link menu tidak rusak
            'content' => $this->request->getPost('content'),
            'meta_description' => $this->request->getPost('meta_description'),
        ]);

        return redirect()->to('admin/page')->with('success', 'Halaman berhasil diperbarui!');
    }
    
    // Reuse fungsi upload image dari Post Controller? 
    // Sebaiknya buat sendiri atau gunakan route yang sama jika logicnya sama.
    // Kita gunakan route 'admin/post/upload_image' saja di view nanti agar hemat kode.
}