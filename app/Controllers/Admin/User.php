<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Pengguna',
            'users' => $this->userModel->findAll(),
            // Sesuaikan key session ('id' atau 'user_id') dengan yang Anda gunakan di Auth/Login controller
            'currentUserId' => session()->get('id') ?? session()->get('user_id') 
        ];
        return view('admin/user/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah User Baru',
            'validation' => \Config\Services::validation(),
            'user' => null
        ];
        return view('admin/user/form', $data);
    }

    public function create()
    {
        if (!$this->validate([
            'name'     => 'required',
            'username' => 'required|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
        ])) {
            return redirect()->back()->withInput();
        }

        $this->userModel->save([
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            // Enkripsi password menggunakan hash bawaan PHP
            'password' => password_hash((string)$this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('admin/user')->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $currentUserId = session()->get('id') ?? session()->get('user_id');

        // PROTEKSI SUPER ADMIN: Jika yang diedit ID 1, tapi yang login bukan ID 1 -> Tolak!
        if ($id == 1 && $currentUserId != 1) {
            return redirect()->to('admin/user')->with('error', 'Akses ditolak! Hanya Super Admin yang dapat mengubah profilnya sendiri.');
        }

        $user = $this->userModel->find($id);
        if (!$user) return redirect()->to('admin/user');

        $data = [
            'title'      => 'Edit Akun Pengguna',
            'validation' => \Config\Services::validation(),
            'user'       => $user
        ];
        return view('admin/user/form', $data);
    }

    public function update($id)
    {
        $currentUserId = session()->get('id') ?? session()->get('user_id');

        // PROTEKSI SUPER ADMIN
        if ($id == 1 && $currentUserId != 1) {
            return redirect()->to('admin/user')->with('error', 'Akses ditolak! Hanya Super Admin yang dapat mengubah profilnya sendiri.');
        }

        // Validasi is_unique dengan pengecualian ID yang sedang diedit
        $rules = [
            'name'     => 'required',
            'username' => "required|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email|is_unique[users.email,id,{$id}]",
        ];

        // Jika form password diisi, maka wajib minimal 6 karakter
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $dataUpdate = [
            'id'       => $id,
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
        ];

        // Update password ke database HANYA JIKA field password diisi
        if ($password = $this->request->getPost('password')) {
            $dataUpdate['password'] = password_hash((string)$password, PASSWORD_DEFAULT);
        }

        $this->userModel->save($dataUpdate);

        return redirect()->to('admin/user')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        $currentUserId = session()->get('id') ?? session()->get('user_id');

        // PROTEKSI MUTLAK: Super Admin tidak boleh dihapus oleh siapapun
        if ($id == 1) {
            return redirect()->to('admin/user')->with('error', 'Super Admin sistem tidak dapat dihapus!');
        }

        // PROTEKSI TAMBAHAN: Mencegah bunuh diri (Admin menghapus akunnya sendiri saat sedang login)
        if ($id == $currentUserId) {
            return redirect()->to('admin/user')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri saat sedang login!');
        }

        $this->userModel->delete($id);
        return redirect()->to('admin/user')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}