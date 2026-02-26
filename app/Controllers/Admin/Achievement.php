<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AchievementModel;

class Achievement extends BaseController
{
    protected $achievementModel;

    public function __construct()
    {
        $this->achievementModel = new AchievementModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Prestasi',
            'achievements' => $this->achievementModel->orderBy('event_date', 'DESC')->findAll()
        ];
        return view('admin/achievement/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Prestasi Baru',
            'validation' => \Config\Services::validation(),
            'achievement' => null
        ];
        return view('admin/achievement/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'title' => 'required',
            'rank_badge' => 'required',
            'event_date' => 'required',
            'image' => 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->back()->withInput();
        }

        $imageName = null;
        if ($file = $this->request->getFile('image')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $imageName = $file->getRandomName();
                $file->move('uploads/achievements', $imageName);
            }
        }

        $this->achievementModel->save([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'rank_badge' => $this->request->getPost('rank_badge'),
            'event_date' => $this->request->getPost('event_date'),
            'image' => $imageName,
        ]);

        return redirect()->to('admin/achievement')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Prestasi',
            'validation' => \Config\Services::validation(),
            'achievement' => $this->achievementModel->find($id)
        ];
        return view('admin/achievement/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'title' => 'required',
            'rank_badge' => 'required',
            'event_date' => 'required',
            'image' => 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->back()->withInput();
        }

        $oldData = $this->achievementModel->find($id);
        $imageName = $oldData['image'];

        if ($file = $this->request->getFile('image')) {
            if ($file->isValid() && !$file->hasMoved()) {
                // Hapus gambar lama jika ada
                if ($imageName && file_exists('uploads/achievements/' . $imageName)) {
                    unlink('uploads/achievements/' . $imageName);
                }
                $imageName = $file->getRandomName();
                $file->move('uploads/achievements', $imageName);
            }
        }

        $this->achievementModel->save([
            'id' => $id,
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'rank_badge' => $this->request->getPost('rank_badge'),
            'event_date' => $this->request->getPost('event_date'),
            'image' => $imageName,
        ]);

        return redirect()->to('admin/achievement')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $data = $this->achievementModel->find($id);
        if ($data['image'] && file_exists('uploads/achievements/' . $data['image'])) {
            unlink('uploads/achievements/' . $data['image']);
        }
        $this->achievementModel->delete($id);
        return redirect()->to('admin/achievement')->with('success', 'Prestasi berhasil dihapus.');
    }
}