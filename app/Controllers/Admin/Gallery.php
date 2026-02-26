<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class Gallery extends BaseController
{
    protected $galleryModel;

    public function __construct()
    {
        $this->galleryModel = new GalleryModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Galeri',
            'galleries' => $this->galleryModel->orderBy('created_at', 'DESC')->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/gallery/index', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'title' => 'required',
            'category' => 'required',
            'image' => 'uploaded[image]|max_size[image,4096]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->to('admin/gallery')->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');
        $fileName = $file->getRandomName();
        
        // FCPATH
        $file->move(FCPATH . 'uploads/gallery', $fileName);

        $this->galleryModel->save([
            'title' => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'image' => $fileName
        ]);

        return redirect()->to('admin/gallery')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $foto = $this->galleryModel->find($id);
        if ($foto) {
            // FCPATH untuk mengecek dan menghapus file
            if (!empty($foto['image']) && file_exists(FCPATH . 'uploads/gallery/' . $foto['image'])) {
                unlink(FCPATH . 'uploads/gallery/' . $foto['image']);
            }
            $this->galleryModel->delete($id);
            return redirect()->to('admin/gallery')->with('success', 'Foto dihapus.');
        }
        return redirect()->to('admin/gallery')->with('error', 'Data tidak ditemukan.');
    }
}