<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MessageModel;

class Message extends BaseController
{
    protected $messageModel;

    public function __construct()
    {
        $this->messageModel = new MessageModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Pesan Masuk',
            // Urutkan dari yang terbaru
            'messages' => $this->messageModel->orderBy('created_at', 'DESC')->findAll()
        ];
        return view('admin/message/index', $data);
    }

    // Fitur "Approve" (Tandai Selesai/Dibaca)
    public function mark_read($id)
    {
        $this->messageModel->update($id, ['status' => 'read']);
        return redirect()->back()->with('success', 'Pesan ditandai sudah dibaca/selesai.');
    }

    public function delete($id)
    {
        $this->messageModel->delete($id);
        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }
}