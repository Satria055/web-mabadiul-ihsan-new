<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\CategoryModel;

class Post extends BaseController
{
    protected $postModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        if ($keyword) {
            $this->postModel->like('title', $keyword);
        }

        $data = [
            'title' => 'Manajemen Berita',
            'posts' => $this->postModel->orderBy('created_at', 'DESC')->paginate(10, 'posts'),
            'pager' => $this->postModel->pager,
            'keyword' => $keyword
        ];

        return view('admin/post/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tulis Berita Baru',
            'categories' => $this->categoryModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/post/form', $data);
    }

    public function store()
    {
        // min_length[3] bukan min_length(3)
        if (!$this->validate([
            'title' => 'required|min_length[3]', 
            'content' => 'required',
            'thumbnail' => 'uploaded[thumbnail]|max_size[thumbnail,2048]|is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->back()->withInput();
        }

        $fileGambar = $this->request->getFile('thumbnail');
        $namaGambar = $fileGambar->getRandomName();
        $fileGambar->move('uploads/posts', $namaGambar);

        // Ambil data tanggal
        $publishedAt = $this->request->getPost('published_at');
        if(empty($publishedAt)) $publishedAt = date('Y-m-d H:i:s');

        $this->postModel->save([
            'title' => $this->request->getPost('title'),
            'slug'  => $this->request->getPost('slug') ?: url_title($this->request->getPost('title'), '-', true),
            'meta_description' => $this->request->getPost('meta_description'),
            'category' => $this->request->getPost('category'),
            'content' => $this->request->getPost('content'),
            'thumbnail' => $namaGambar,
            'status' => $this->request->getPost('status'),
            'event_date' => $this->request->getPost('event_date') ?: null,
            'published_at' => $publishedAt,
            'author_id' => session()->get('id')
        ]);

        return redirect()->to('admin/post')->with('success', 'Berita berhasil disimpan!');
    }

    public function edit($id)
    {
        $post = $this->postModel->find($id);
        if (!$post) return redirect()->to('admin/post');

        $data = [
            'title' => 'Edit Berita',
            'categories' => $this->categoryModel->findAll(),
            'validation' => \Config\Services::validation(),
            'post' => $post
        ];
        return view('admin/post/form', $data);
    }

    public function update($id)
    {
        // min_length[3] bukan min_length(3)
        if (!$this->validate([
            'title' => 'required|min_length[3]',
            'content' => 'required'
        ])) {
            return redirect()->back()->withInput();
        }

        $dataUpdate = [
            'id' => $id,
            'title' => $this->request->getPost('title'),
            'slug'  => $this->request->getPost('slug'),
            'meta_description' => $this->request->getPost('meta_description'),
            'category' => $this->request->getPost('category'),
            'content' => $this->request->getPost('content'),
            'status' => $this->request->getPost('status'),
            'event_date' => $this->request->getPost('event_date') ?: null,
            'published_at' => $this->request->getPost('published_at'),
        ];

        // Handle Gambar
        $fileGambar = $this->request->getFile('thumbnail');
        if ($fileGambar->getError() != 4) {
            $postLama = $this->postModel->find($id);
            if ($postLama['thumbnail'] != 'default.jpg' && file_exists('uploads/posts/' . $postLama['thumbnail'])) {
                unlink('uploads/posts/' . $postLama['thumbnail']);
            }
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/posts', $namaGambar);
            $dataUpdate['thumbnail'] = $namaGambar;
        }

        $this->postModel->save($dataUpdate);
        return redirect()->to('admin/post')->with('success', 'Berita berhasil diperbarui!');
    }

    // FUNGSI KHUSUS UPLOAD GAMBAR DARI TINYMCE
    public function uploadImage()
    {
        // Validasi
        if (!$this->validate([
            'file' => 'uploaded[file]|max_size[file,2048]|is_image[file]|mime_in[file,image/jpg,image/jpeg,image/png]'
        ])) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'File tidak valid atau terlalu besar (Max 2MB)']);
        }

        // Proses Upload
        $file = $this->request->getFile('file');
        $namaFile = $file->getRandomName(); 
        
        // Simpan di folder public/uploads/content
        $file->move('uploads/content', $namaFile); 

        // Return JSON
        return $this->response->setJSON([
            'location' => base_url('uploads/content/' . $namaFile)
        ]);
    }

    public function ajax_add_category()
    {
        if(!$this->request->isAJAX()) return;

        $name = $this->request->getPost('name');
        if($name) {
            $this->categoryModel->insert([
                'name' => $name,
                'slug' => url_title($name, '-', true)
            ]);
            return $this->response->setJSON(['status' => 'success', 'name' => $name]);
        }
        return $this->response->setJSON(['status' => 'error']);
    }

    public function delete($id)
    {
        $post = $this->postModel->find($id);
        if ($post && file_exists('uploads/posts/' . $post['thumbnail'])) {
            unlink('uploads/posts/' . $post['thumbnail']);
        }
        $this->postModel->delete($id);
        return redirect()->to('admin/post')->with('success', 'Berita dihapus!');
    }
}