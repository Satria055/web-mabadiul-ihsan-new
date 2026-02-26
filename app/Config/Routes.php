<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================================================================
// 1. HALAMAN UTAMA & PUBLIK
// =========================================================================

// Landing Page
$routes->get('/', 'Public\Home::index');

// Berita & Artikel
$routes->get('berita', 'Public\News::index');                          
$routes->get('berita/kategori/(:segment)', 'Public\News::category/$1'); 
$routes->get('berita/(:segment)', 'Public\News::detail/$1');            

// Halaman Profil Statis
$routes->get('profil/(:segment)', 'Public\Page::detail/$1');

// Unit Pendidikan (Publik)
$routes->get('pendidikan', 'Public\Unit::index');        // Halaman daftar semua unit
$routes->get('pendidikan/(:segment)', 'Public\Unit::detail/$1'); // Halaman detail unit

// --- PERBAIKAN: TAMBAHAN RUTE BARU DARI NAVBAR ---
// Program Unggulan
$routes->get('program', 'Public\Program::index');

// Testimoni
$routes->get('testimoni', 'Public\Testimonial::index');

// Alur Pendaftaran / PPDB
$routes->get('pendaftaran', 'Public\Admission::index');
// -------------------------------------------------

// Prestasi
$routes->get('prestasi', 'Public\Achievement::index');

// Kemitraan (Partner)
$routes->get('kemitraan', 'Public\Partner::index');

// Galeri
$routes->get('galeri', 'Public\Gallery::index');

// Kontak & Pesan
$routes->get('kontak', 'Public\Contact::index');
$routes->post('kontak/send', 'Public\Contact::send');

// Portal Siakad
$routes->get('siakad', 'Public\Siakad::index');


// =========================================================================
// 2. HALAMAN ADMIN (BACKEND)
// =========================================================================

$routes->group('admin', function($routes) {
    
    // --- Autentikasi (Bisa diakses tanpa login) ---
    $routes->get('login', 'Admin\Auth::login');
    $routes->post('login/auth', 'Admin\Auth::authentication');
    $routes->get('logout', 'Admin\Auth::logout');

    // --- Halaman Terproteksi (Wajib Login / Filter 'auth') ---
    $routes->group('', ['filter' => 'auth'], function($routes) {
        
        // Dashboard
        $routes->get('dashboard', 'Admin\Dashboard::index');
        
        // Pengaturan Website
        $routes->get('settings', 'Admin\Settings::index');
        $routes->post('settings/update', 'Admin\Settings::update');

        // Manajemen Berita (CRUD Lengkap)
        $routes->get('post', 'Admin\Post::index');
        $routes->get('post/create', 'Admin\Post::create');
        $routes->post('post/store', 'Admin\Post::store');
        $routes->get('post/edit/(:num)', 'Admin\Post::edit/$1');
        $routes->post('post/update/(:num)', 'Admin\Post::update/$1');
        $routes->get('post/delete/(:num)', 'Admin\Post::delete/$1'); // Support GET delete jika via link
        $routes->delete('post/delete/(:num)', 'Admin\Post::delete/$1'); // Support DELETE method via form
        
        // AJAX & Upload Helper Berita
        $routes->post('post/ajax_category', 'Admin\Post::ajax_add_category');
        $routes->post('post/upload_image', 'Admin\Post::uploadImage');

        // Manajemen Halaman Profil
        $routes->get('page', 'Admin\Page::index');
        $routes->get('page/edit/(:num)', 'Admin\Page::edit/$1');
        $routes->post('page/update/(:num)', 'Admin\Page::update/$1');

        // Manajemen Unit Pendidikan (FULL CRUD - DIPERBARUI)
        $routes->get('unit', 'Admin\Unit::index');           // List Data
        $routes->get('unit/new', 'Admin\Unit::new');         // Form Tambah
        $routes->post('unit/create', 'Admin\Unit::create');  // Proses Simpan
        $routes->get('unit/edit/(:num)', 'Admin\Unit::edit/$1'); // Form Edit
        $routes->post('unit/update/(:num)', 'Admin\Unit::update/$1'); // Proses Update
        $routes->delete('unit/delete/(:num)', 'Admin\Unit::delete/$1'); // Proses Hapus (Method DELETE)
        $routes->get('unit/delete/(:num)', 'Admin\Unit::delete/$1');    // Fallback Hapus (Method GET jika via link biasa)

        // Manajemen Prestasi
        $routes->get('achievement', 'Admin\Achievement::index');
        $routes->get('achievement/new', 'Admin\Achievement::new');
        $routes->post('achievement/create', 'Admin\Achievement::create');
        $routes->get('achievement/edit/(:num)', 'Admin\Achievement::edit/$1');
        $routes->post('achievement/update/(:num)', 'Admin\Achievement::update/$1');
        $routes->delete('achievement/delete/(:num)', 'Admin\Achievement::delete/$1');
        $routes->get('achievement/delete/(:num)', 'Admin\Achievement::delete/$1'); // Fallback

        // Manajemen Kemitraan
        $routes->get('partner', 'Admin\Partner::index');
        $routes->get('partner/new', 'Admin\Partner::new');
        $routes->post('partner/create', 'Admin\Partner::create');
        $routes->get('partner/edit/(:num)', 'Admin\Partner::edit/$1');
        $routes->post('partner/update/(:num)', 'Admin\Partner::update/$1');
        $routes->delete('partner/delete/(:num)', 'Admin\Partner::delete/$1');

        // Manajemen Alur Pendaftaran
        $routes->get('admission', 'Admin\Admission::index');
        $routes->get('admission/new', 'Admin\Admission::new');
        $routes->post('admission/create', 'Admin\Admission::create');
        $routes->get('admission/edit/(:num)', 'Admin\Admission::edit/$1');
        $routes->post('admission/update/(:num)', 'Admin\Admission::update/$1');
        $routes->delete('admission/delete/(:num)', 'Admin\Admission::delete/$1');

        // Manajemen Galeri
        $routes->get('gallery', 'Admin\Gallery::index');
        $routes->post('gallery/create', 'Admin\Gallery::create');
        $routes->delete('gallery/delete/(:num)', 'Admin\Gallery::delete/$1');

        // Pesan Masuk
        $routes->get('message', 'Admin\Message::index');
        $routes->get('message/mark_read/(:num)', 'Admin\Message::mark_read/$1');
        $routes->delete('message/delete/(:num)', 'Admin\Message::delete/$1');

        // Manajemen Pengguna (Admin & Super Admin)
        $routes->get('user', 'Admin\User::index');
        $routes->get('user/new', 'Admin\User::new');
        $routes->post('user/create', 'Admin\User::create');
        $routes->get('user/edit/(:num)', 'Admin\User::edit/$1');
        $routes->post('user/update/(:num)', 'Admin\User::update/$1');
        $routes->delete('user/delete/(:num)', 'Admin\User::delete/$1');

        // Manajemen Program Unggulan
        $routes->get('program', 'Admin\Program::index');
        $routes->get('program/new', 'Admin\Program::new');
        $routes->post('program/create', 'Admin\Program::create');
        $routes->get('program/edit/(:num)', 'Admin\Program::edit/$1');
        $routes->post('program/update/(:num)', 'Admin\Program::update/$1');
        $routes->delete('program/delete/(:num)', 'Admin\Program::delete/$1');

        // Manajemen Testimoni
        $routes->get('testimonial', 'Admin\Testimonial::index');
        $routes->get('testimonial/new', 'Admin\Testimonial::new');
        $routes->post('testimonial/create', 'Admin\Testimonial::create');
        $routes->get('testimonial/edit/(:num)', 'Admin\Testimonial::edit/$1');
        $routes->post('testimonial/update/(:num)', 'Admin\Testimonial::update/$1');
        $routes->delete('testimonial/delete/(:num)', 'Admin\Testimonial::delete/$1');
    });

});