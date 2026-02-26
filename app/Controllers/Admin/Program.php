<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProgramModel;

class Program extends BaseController
{
    protected $programModel;

    public function __construct()
    {
        $this->programModel = new ProgramModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Program Unggulan',
            'programs' => $this->programModel->findAll()
        ];
        return view('admin/program/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Program',
            'validation' => \Config\Services::validation(),
            'program' => null
        ];
        return view('admin/program/form', $data);
    }

    public function create()
    {
        if (!$this->validate(['title' => 'required', 'icon' => 'required'])) {
            return redirect()->back()->withInput();
        }

        // Tangkap array fitur dan ubah ke JSON
        $features = $this->request->getPost('features') ?? [];
        $features = array_filter($features); // Hapus input yang kosong
        
        $this->programModel->save([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon'),
            'features' => json_encode(array_values($features))
        ]);

        return redirect()->to('admin/program')->with('success', 'Program unggulan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Program',
            'validation' => \Config\Services::validation(),
            'program' => $this->programModel->find($id)
        ];
        return view('admin/program/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate(['title' => 'required', 'icon' => 'required'])) {
            return redirect()->back()->withInput();
        }

        $features = $this->request->getPost('features') ?? [];
        $features = array_filter($features);
        
        $this->programModel->save([
            'id' => $id,
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon'),
            'features' => json_encode(array_values($features))
        ]);

        return redirect()->to('admin/program')->with('success', 'Program unggulan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->programModel->delete($id);
        return redirect()->to('admin/program')->with('success', 'Program berhasil dihapus.');
    }
}