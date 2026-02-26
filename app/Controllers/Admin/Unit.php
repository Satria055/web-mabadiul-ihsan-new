<?php

namespace App\Controllers\Admin;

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
        $filterType = $this->request->getGet('type');

        if ($filterType && in_array($filterType, ['formal', 'non-formal'])) {
            $units = $this->unitModel->where('type', $filterType)->findAll();
        } else {
            $units = $this->unitModel->findAll();
        }

        $data = [
            'title' => 'Manajemen Unit Pendidikan',
            'units' => $units,
            'activeFilter' => $filterType
        ];
        return view('admin/unit/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Unit Baru',
            'validation' => \Config\Services::validation(),
            'unit' => null
        ];
        return view('admin/unit/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'name' => 'required|min_length[3]',
            'headmaster_name' => 'required',
            'logo' => 'max_size[logo,2048]|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png]',
            'headmaster_photo' => 'max_size[headmaster_photo,2048]|is_image[headmaster_photo]|mime_in[headmaster_photo,image/jpg,image/jpeg,image/png]',
            'hero_image' => 'max_size[hero_image,2048]|is_image[hero_image]|mime_in[hero_image,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->back()->withInput();
        }

        $slug = url_title($this->request->getPost('name'), '-', true);

        $logoName = 'default-logo.png';
        $headName = 'default-head.jpg';
        $heroName = 'default-hero.jpg';

        $uploadPath = FCPATH . 'uploads/units';

        if ($file = $this->request->getFile('logo')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $logoName = $file->getRandomName();
                $file->move($uploadPath, $logoName);
            }
        }
        if ($file = $this->request->getFile('headmaster_photo')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $headName = $file->getRandomName();
                $file->move($uploadPath, $headName);
            }
        }
        if ($file = $this->request->getFile('hero_image')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $heroName = $file->getRandomName();
                $file->move($uploadPath, $heroName);
            }
        }

        $this->unitModel->save([
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
            'type' => $this->request->getPost('type'),
            'link_siakad' => $this->request->getPost('link_siakad'), // Menyimpan link siakad
            'headmaster_name' => $this->request->getPost('headmaster_name'),
            'logo' => $logoName,
            'headmaster_photo' => $headName,
            'hero_image' => $heroName,
            'description' => $this->request->getPost('description'),
            'facilities' => $this->request->getPost('facilities'),
            'meta_description' => $this->request->getPost('meta_description'),
        ]);

        return redirect()->to('admin/unit')->with('success', 'Unit baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $unit = $this->unitModel->find($id);
        if (!$unit) return redirect()->to('admin/unit');

        $data = [
            'title' => 'Edit Unit: ' . $unit['name'],
            'unit' => $unit,
            'validation' => \Config\Services::validation()
        ];
        return view('admin/unit/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'name' => 'required',
            'headmaster_name' => 'required',
            'logo' => 'max_size[logo,2048]|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png]',
            'headmaster_photo' => 'max_size[headmaster_photo,2048]|is_image[headmaster_photo]|mime_in[headmaster_photo,image/jpg,image/jpeg,image/png]',
            'hero_image' => 'max_size[hero_image,2048]|is_image[hero_image]|mime_in[hero_image,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->back()->withInput();
        }

        $unitLama = $this->unitModel->find($id);
        
        $dataUpdate = [
            'id' => $id,
            'name' => $this->request->getPost('name'),
            'slug' => url_title($this->request->getPost('name'), '-', true),
            'type' => $this->request->getPost('type'),
            'link_siakad' => $this->request->getPost('link_siakad'), // Mengupdate link siakad
            'headmaster_name' => $this->request->getPost('headmaster_name'),
            'description' => $this->request->getPost('description'),
            'facilities' => $this->request->getPost('facilities'),
            'meta_description' => $this->request->getPost('meta_description'),
        ];

        $handleUpload = function($fieldName, $oldFileName, $path) use ($unitLama) {
            $file = $this->request->getFile($fieldName);
            $fullPath = FCPATH . $path;
            
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if ($oldFileName != 'default-logo.png' && $oldFileName != 'default-head.jpg' && $oldFileName != 'default-hero.jpg') {
                    if (file_exists($fullPath . '/' . $oldFileName)) {
                        unlink($fullPath . '/' . $oldFileName);
                    }
                }
                $newName = $file->getRandomName();
                $file->move($fullPath, $newName);
                return $newName;
            }
            return $oldFileName;
        };

        $dataUpdate['logo'] = $handleUpload('logo', $unitLama['logo'], 'uploads/units');
        $dataUpdate['headmaster_photo'] = $handleUpload('headmaster_photo', $unitLama['headmaster_photo'], 'uploads/units');
        $dataUpdate['hero_image'] = $handleUpload('hero_image', $unitLama['hero_image'], 'uploads/units');

        $this->unitModel->save($dataUpdate);

        return redirect()->to('admin/unit')->with('success', 'Data unit berhasil diperbarui!');
    }

    public function delete($id)
    {
        $unit = $this->unitModel->find($id);
        if ($unit) {
            $path = FCPATH . 'uploads/units/';
            $defaults = ['default-logo.png', 'default-head.jpg', 'default-hero.jpg'];

            if (!in_array($unit['logo'], $defaults) && file_exists($path . $unit['logo'])) unlink($path . $unit['logo']);
            if (!in_array($unit['headmaster_photo'], $defaults) && file_exists($path . $unit['headmaster_photo'])) unlink($path . $unit['headmaster_photo']);
            if (!in_array($unit['hero_image'], $defaults) && file_exists($path . $unit['hero_image'])) unlink($path . $unit['hero_image']);

            $this->unitModel->delete($id);
            return redirect()->to('admin/unit')->with('success', 'Unit berhasil dihapus.');
        }
        return redirect()->to('admin/unit')->with('error', 'Unit tidak ditemukan.');
    }
}