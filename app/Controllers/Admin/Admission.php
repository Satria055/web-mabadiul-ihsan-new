<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdmissionModel;

class Admission extends BaseController
{
    protected $admissionModel;

    public function __construct()
    {
        $this->admissionModel = new AdmissionModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Alur Pendaftaran',
            // Urutkan berdasarkan langkah (step_number)
            'admissions' => $this->admissionModel->orderBy('step_number', 'ASC')->findAll()
        ];
        return view('admin/admission/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Langkah',
            'validation' => \Config\Services::validation(),
            'admission' => null
        ];
        return view('admin/admission/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'step_number' => 'required|integer',
            'title' => 'required',
            'icon' => 'required',
        ])) {
            return redirect()->back()->withInput();
        }

        $this->admissionModel->save([
            'step_number' => $this->request->getPost('step_number'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon'),
        ]);

        return redirect()->to('admin/admission')->with('success', 'Langkah pendaftaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Langkah',
            'validation' => \Config\Services::validation(),
            'admission' => $this->admissionModel->find($id)
        ];
        return view('admin/admission/form', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'step_number' => 'required|integer',
            'title' => 'required',
            'icon' => 'required',
        ])) {
            return redirect()->back()->withInput();
        }

        $this->admissionModel->save([
            'id' => $id,
            'step_number' => $this->request->getPost('step_number'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon'),
        ]);

        return redirect()->to('admin/admission')->with('success', 'Data diperbarui.');
    }

    public function delete($id)
    {
        $this->admissionModel->delete($id);
        return redirect()->to('admin/admission')->with('success', 'Langkah dihapus.');
    }
}