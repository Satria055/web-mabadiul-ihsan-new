<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\CategoryModel;

class News extends BaseController
{
    protected $postModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->categoryModel = new CategoryModel();
    }

    // 1. HALAMAN ARSIP (SEMUA BERITA)
    public function index()
    {
        $data = $this->data; // Ambil data global (header/footer)
        $data['title'] = "Arsip Berita & Artikel | " . ($data['site']['site_name'] ?? '');
        
        // Ambil Berita (Pagination 6 per halaman)
        $data['posts'] = $this->postModel->where('status', 'published')
                                         ->orderBy('published_at', 'DESC')
                                         ->paginate(6, 'posts');
        $data['pager'] = $this->postModel->pager;
        
        // Data untuk Sidebar
        $data['categories'] = $this->categoryModel->findAll();
        $data['recent_posts'] = $this->postModel->where('status', 'published')
                                                ->orderBy('published_at', 'DESC')
                                                ->limit(5)->find();

        return view('public/news/index', $data);
    }

    // 2. HALAMAN FILTER KATEGORI
    public function category($slug)
    {
        $data = $this->data;
        
        // Cek kategori ada atau tidak
        $category = $this->categoryModel->where('slug', $slug)->first();
        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Kategori tidak ditemukan.");
        }

        $data['title'] = "Kategori: " . $category['name'] . " | " . ($data['site']['site_name'] ?? '');
        $data['category_name'] = $category['name'];

        // Ambil Berita berdasarkan Nama Kategori (Sesuai struktur DB kita sebelumnya)
        $data['posts'] = $this->postModel->where('status', 'published')
                                         ->where('category', $category['name'])
                                         ->orderBy('published_at', 'DESC')
                                         ->paginate(6, 'posts');
        $data['pager'] = $this->postModel->pager;

        // Sidebar
        $data['categories'] = $this->categoryModel->findAll();
        $data['recent_posts'] = $this->postModel->where('status', 'published')
                                                ->orderBy('published_at', 'DESC')
                                                ->limit(5)->find();

        return view('public/news/index', $data); // Reuse view index
    }

    // 3. HALAMAN DETAIL BERITA
    public function detail($slug)
    {
        $data = $this->data;

        // Ambil Post berdasarkan Slug
        $post = $this->postModel->where('slug', $slug)
                                ->where('status', 'published')
                                ->first();

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Berita tidak ditemukan.");
        }

        // Update View Count
        $this->postModel->update($post['id'], ['views' => $post['views'] + 1]);

        $data['title'] = $post['title'];
        $data['post'] = $post;
        
        // Sidebar
        $data['categories'] = $this->categoryModel->findAll();
        $data['related_posts'] = $this->postModel->where('status', 'published')
                                                 ->where('category', $post['category'])
                                                 ->where('id !=', $post['id']) // Jangan tampilkan berita yang sedang dibuka
                                                 ->limit(4)
                                                 ->find();

        return view('public/news/detail', $data);
    }
}