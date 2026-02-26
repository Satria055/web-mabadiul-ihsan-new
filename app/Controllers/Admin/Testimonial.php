<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TestimonialModel;

class Testimonial extends BaseController
{
    protected $testiModel;

    public function __construct()
    {
        $this->testiModel = new TestimonialModel();
    }

    public function index()
    {
        $data = ['title' => 'Manajemen Testimoni', 'testimonials' => $this->testiModel->orderBy('id', 'DESC')->findAll()];
        return view('admin/testimonial/index', $data);
    }

    public function new()
    {
        $data = ['title' => 'Tambah Testimoni', 'validation' => \Config\Services::validation(), 'testi' => null];
        return view('admin/testimonial/form', $data);
    }

    public function create()
    {
        if (!$this->validate(['name' => 'required', 'role' => 'required', 'content' => 'required', 'avatar' => 'max_size[avatar,2048]|is_image[avatar]'])) {
            return redirect()->back()->withInput();
        }

        $avatarName = 'default-avatar.png';
        if ($file = $this->request->getFile('avatar')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $avatarName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/testimonials', $avatarName);
            }
        }

        $this->testiModel->save([
            'name' => $this->request->getPost('name'),
            'role' => $this->request->getPost('role'),
            'content' => $this->request->getPost('content'),
            'avatar' => $avatarName
        ]);

        return redirect()->to('admin/testimonial')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = ['title' => 'Edit Testimoni', 'validation' => \Config\Services::validation(), 'testi' => $this->testiModel->find($id)];
        return view('admin/testimonial/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate(['name' => 'required', 'content' => 'required', 'avatar' => 'max_size[avatar,2048]|is_image[avatar]'])) {
            return redirect()->back()->withInput();
        }

        $oldData = $this->testiModel->find($id);
        $avatarName = $oldData['avatar'];

        if ($file = $this->request->getFile('avatar')) {
            if ($file->isValid() && !$file->hasMoved()) {
                if ($avatarName != 'default-avatar.png' && file_exists(FCPATH . 'uploads/testimonials/' . $avatarName)) {
                    unlink(FCPATH . 'uploads/testimonials/' . $avatarName);
                }
                $avatarName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/testimonials', $avatarName);
            }
        }

        $this->testiModel->save([
            'id' => $id, 'name' => $this->request->getPost('name'), 'role' => $this->request->getPost('role'),
            'content' => $this->request->getPost('content'), 'avatar' => $avatarName
        ]);

        return redirect()->to('admin/testimonial')->with('success', 'Testimoni diperbarui.');
    }

    public function delete($id)
    {
        $data = $this->testiModel->find($id);
        if ($data['avatar'] != 'default-avatar.png' && file_exists(FCPATH . 'uploads/testimonials/' . $data['avatar'])) {
            unlink(FCPATH . 'uploads/testimonials/' . $data['avatar']);
        }
        $this->testiModel->delete($id);
        return redirect()->to('admin/testimonial')->with('success', 'Testimoni dihapus.');
    }
}