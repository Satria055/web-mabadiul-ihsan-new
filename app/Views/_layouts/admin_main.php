<?php
// Memanggil pengaturan database untuk memastikan logo bisa dimuat di seluruh halaman admin
$db = \Config\Database::connect();
$site = $db->table('settings')->where('id', 1)->get()->getRowArray() ?: [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?> | <?= esc($site['site_name'] ?? "Mabadi'ul Ihsan") ?></title>

    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/favicon.png') ?>">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-neutral-100 font-sans text-neutral-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-primary-dark text-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shadow-xl flex flex-col">
            
            <div class="flex items-center justify-center h-16 bg-primary shadow-md border-b border-white/10 px-4">
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center justify-center h-full w-full hover:scale-105 transition-transform duration-300">
                    <?php if(!empty($site['site_logo']) && file_exists(FCPATH . 'uploads/settings/' . $site['site_logo'])): ?>
                        <img src="<?= base_url('uploads/settings/' . $site['site_logo']) ?>" alt="Logo Admin" class="h-10 object-contain">
                    <?php else: ?>
                        <div class="flex items-center gap-2 font-serif font-bold tracking-wide">
                            <i class="ph-fill ph-mosque text-secondary text-xl"></i>
                            <span>ADMIN PANEL</span>
                        </div>
                    <?php endif; ?>
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 space-y-1">
                
                <div class="px-4 mb-2 text-xs font-bold text-neutral-400 uppercase tracking-wider">Utama</div>
                
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center gap-3 px-6 py-3 hover:bg-white/10 border-l-4 <?= uri_string() == 'admin/dashboard' ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-squares-four text-lg"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <div class="px-4 mt-6 mb-2 text-xs font-bold text-neutral-400 uppercase tracking-wider">Manajemen Konten</div>
                
                <a href="<?= base_url('admin/page') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/page' || strpos(uri_string(), 'admin/page') !== false) ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-files text-lg"></i>
                    <span class="font-medium">Halaman Profil</span>
                </a>

                <a href="<?= base_url('admin/program') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/program') ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-cards text-lg"></i>
                    <span class="font-medium">Program Unggulan</span>
                </a>
                
                <a href="<?= base_url('admin/unit') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/unit' || strpos(uri_string(), 'admin/unit') !== false) ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-buildings text-lg"></i>
                    <span class="font-medium">Unit Pendidikan</span>
                </a>

                <a href="<?= base_url('admin/post') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/post' || strpos(uri_string(), 'admin/post') !== false) ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-newspaper text-lg"></i>
                    <span class="font-medium">Berita & Artikel</span>
                </a>

                <a href="<?= base_url('admin/gallery') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/gallery' || strpos(uri_string(), 'admin/gallery') !== false) ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-image text-lg"></i>
                    <span class="font-medium">Galeri Foto</span>
                </a>
                
                <a href="<?= base_url('admin/achievement') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/achievement' || strpos(uri_string(), 'admin/achievement') !== false) ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-trophy text-lg"></i>
                    <span class="font-medium">Prestasi</span>
                </a>

                <a href="<?= base_url('admin/admission') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/admission' || strpos(uri_string(), 'admin/admission') !== false) ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-steps text-lg"></i>
                    <span class="font-medium">Alur Pendaftaran</span>
                </a>

                <a href="<?= base_url('admin/partner') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/partner' || strpos(uri_string(), 'admin/partner') !== false) ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-users-three text-lg"></i>
                    <span class="font-medium">Partner & Kemitraan</span>
                </a>
                
                <a href="<?= base_url('admin/testimonial') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/testimonial') ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-quotes text-lg"></i>
                    <span class="font-medium">Testimoni</span>
                </a>

                <a href="<?= base_url('admin/message') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/message') ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-envelope-simple text-lg"></i>
                    <span class="font-medium">Pesan Masuk</span>
                </a>

                <div class="px-4 mt-6 mb-2 text-xs font-bold text-neutral-400 uppercase tracking-wider">Sistem</div>

                <a href="<?= base_url('admin/settings') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= uri_string() == 'admin/settings' ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-sliders text-lg"></i>
                    <span class="font-medium">Pengaturan Web</span>
                </a>

                <a href="<?= base_url('admin/user') ?>" class="flex items-center gap-3 px-6 py-3 border-l-4 <?= (uri_string() == 'admin/user' || strpos(uri_string(), 'admin/user') !== false) ? 'border-secondary bg-white/5 text-white' : 'border-transparent text-neutral-300 hover:bg-white/10 hover:text-white' ?> transition-all">
                    <i class="ph-bold ph-users text-lg"></i>
                    <span class="font-medium">Manajemen Pengguna</span>
                </a>

            </nav>
            
            </aside>

        <div class="flex-1 flex flex-col overflow-hidden relative">
            
            <header class="flex items-center justify-between h-16 px-6 bg-white shadow-sm border-b border-neutral-200 z-10">
                
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-neutral-500 hover:text-primary focus:outline-none">
                    <i class="ph-bold ph-list text-2xl"></i>
                </button>

                <h1 class="hidden md:block text-lg font-bold text-neutral-700 font-serif">
                    <?= $title ?? 'Dashboard' ?>
                </h1>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <div class="text-sm font-bold text-neutral-800"><?= session()->get('name') ?></div>
                        <div class="text-xs text-neutral-500">Administrator</div>
                    </div>
                    
                    <div class="relative group" x-data="{ open: false }">
                        <button @click="open = !open" class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-colors">
                            <i class="ph-fill ph-user"></i>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-neutral-100 py-1" style="display: none;" x-transition>
                            
                            <a href="<?= base_url('admin/user/edit/' . session()->get('id')) ?>" class="block px-4 py-2 text-sm text-neutral-700 hover:bg-neutral-50 flex items-center gap-2 border-b border-neutral-100">
                                <i class="ph-bold ph-user-circle"></i> Profil Saya
                            </a>
                            
                            <a href="<?= base_url('admin/logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                                <i class="ph-bold ph-sign-out"></i> Keluar Sistem
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-neutral-100 p-6">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
                        <p class="font-bold">Berhasil!</p>
                        <p><?= session()->getFlashdata('success') ?></p>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>

        </div>

        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden" style="display: none;" x-transition.opacity></div>

    </div>

</body>
</html>