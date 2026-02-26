<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\MessageModel;

class Contact extends BaseController
{
    public function index()
    {
        $data = $this->data; 
        $data['title'] = "Hubungi Kami | " . ($data['site']['site_name'] ?? '');

        return view('public/contact/index', $data);
    }

    public function send()
    {
        // Validasi input dari pengunjung
        if (!$this->validate([
            'name'    => 'required',
            'email'   => 'required|valid_email',
            'subject' => 'required',
            'message' => 'required|min_length[10]',
        ])) {
            // Kirimkan pesan error kembali ke view agar pengguna tahu salahnya di mana
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new MessageModel();
        
        // Simpan data aman dengan CI4 Query Builder (otomatis escaping SQL)
        $model->save([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
            'status'  => 'unread'
        ]);

        return redirect()->to('kontak')->with('success', 'Pesan Anda telah terkirim. Terima kasih telah menghubungi kami.');
    }
}