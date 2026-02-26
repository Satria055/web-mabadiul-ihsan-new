<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel; // Load Model User

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login, lempar langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('admin/dashboard');
        }

        $data = [
            'title' => 'Login Administrator'
        ];
        return view('admin/auth/login', $data);
    }

    public function authentication()
    {
        $session = session();
        $userModel = new UserModel(); // Pakai Model, lebih rapi
        
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        // Ambil data user dari database berdasarkan username
        $user = $userModel->where('username', $username)->first();

        if ($user) {
            // PERBAIKAN UTAMA DISINI:
            // Gunakan $user['password'] sesuai nama kolom di database baru
            if (password_verify($password, $user['password'])) {
                
                // Password Benar! Buat Session.
                $ses_data = [
                    'id'        => $user['id'],
                    'name'      => $user['name'],
                    'username'  => $user['username'],
                    'email'     => $user['email'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                
                // Update Last Login
                $userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

                return redirect()->to('admin/dashboard');
            } else {
                // Password Salah
                $session->setFlashdata('error', 'Password salah.');
                return redirect()->to('admin/login');
            }
        } else {
            // User tidak ditemukan
            $session->setFlashdata('error', 'Username tidak ditemukan.');
            return redirect()->to('admin/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('admin/login');
    }
}