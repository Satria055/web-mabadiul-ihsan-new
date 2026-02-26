<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PartnerModel;

class Partner extends BaseController
{
    protected $partnerModel;

    public function __construct()
    {
        $this->partnerModel = new PartnerModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Kemitraan',
            'partners' => $this->partnerModel->findAll()
        ];
        return view('admin/partner/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Mitra Baru',
            'validation' => \Config\Services::validation(),
            'partner' => null
        ];
        return view('admin/partner/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'name' => 'required',
            'logo' => 'uploaded[logo]|max_size[logo,2048]|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->back()->withInput();
        }

        $file = $this->request->getFile('logo');
        $fileName = $file->getRandomName();
        
        // PERBAIKAN: Gunakan FCPATH agar file tersimpan di dalam folder public/
        $file->move(FCPATH . 'uploads/partners', $fileName);

        $this->partnerModel->save([
            'name' => $this->request->getPost('name'),
            'url'  => $this->request->getPost('url'),
            'logo' => $fileName,
        ]);

        return redirect()->to('admin/partner')->with('success', 'Mitra berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Mitra',
            'validation' => \Config\Services::validation(),
            'partner' => $this->partnerModel->find($id)
        ];
        return view('admin/partner/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'name' => 'required',
            'logo' => 'max_size[logo,2048]|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->back()->withInput();
        }

        $oldData = $this->partnerModel->find($id);
        $fileName = $oldData['logo'];

        $file = $this->request->getFile('logo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // PERBAIKAN: Cek dan hapus file fisik menggunakan FCPATH
            if (!empty($fileName) && file_exists(FCPATH . 'uploads/partners/' . $fileName)) {
                unlink(FCPATH . 'uploads/partners/' . $fileName);
            }
            $fileName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/partners', $fileName);
        }

        $this->partnerModel->save([
            'id'   => $id,
            'name' => $this->request->getPost('name'),
            'url'  => $this->request->getPost('url'),
            'logo' => $fileName,
        ]);

        return redirect()->to('admin/partner')->with('success', 'Data mitra diperbarui.');
    }

    public function delete($id)
    {
        $data = $this->partnerModel->find($id);
        
        // PERBAIKAN: Hapus file fisik menggunakan FCPATH
        if (!empty($data['logo']) && file_exists(FCPATH . 'uploads/partners/' . $data['logo'])) {
            unlink(FCPATH . 'uploads/partners/' . $data['logo']);
        }
        
        $this->partnerModel->delete($id);
        return redirect()->to('admin/partner')->with('success', 'Mitra dihapus.');
    }
}