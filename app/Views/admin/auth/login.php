<?php
// Memanggil pengaturan database untuk memastikan logo bisa dimuat di halaman login
$db = \Config\Database::connect();
$site = $db->table('settings')->where('id', 1)->get()->getRowArray() ?: [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator | <?= esc($site['site_name'] ?? "Mabadi'ul Ihsan") ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="bg-neutral-100 font-sans antialiased h-screen flex items-center justify-center relative overflow-hidden">

    <div class="absolute inset-0 z-0">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-primary/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-secondary/10 rounded-full blur-3xl"></div>
    </div>

    <div class="bg-white p-8 md:p-10 rounded-3xl shadow-2xl w-full max-w-md relative z-10 border border-white/50 backdrop-blur-xl">
        
        <div class="text-center mb-8">
            <?php if(!empty($site['site_logo'])): ?>
                <img src="<?= base_url('uploads/settings/' . $site['site_logo']) ?>" alt="Logo Login" class="h-20 mx-auto mb-6 object-contain">
            <?php else: ?>
                <div class="w-16 h-16 bg-primary text-secondary rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary/30">
                    <i class="ph-fill ph-mosque text-3xl"></i>
                </div>
            <?php endif; ?>
            
            <h2 class="text-2xl font-bold text-neutral-800">Welcome Back!</h2>
            <p class="text-neutral-500 text-sm mt-1">Silahkan login untuk mengelola sistem.</p>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg text-sm flex items-center gap-2" role="alert">
                <i class="ph-fill ph-warning-circle text-lg"></i>
                <p><?= session()->getFlashdata('error') ?></p>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/login/auth') ?>" method="post" class="space-y-5">
            <?= csrf_field() ?>
            
            <div>
                <label for="username" class="block text-sm font-medium text-neutral-700 mb-1">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-400">
                        <i class="ph-bold ph-user"></i>
                    </span>
                    <input type="text" name="username" id="username" required 
                        class="block w-full pl-10 pr-3 py-3 border border-neutral-300 rounded-xl leading-5 bg-neutral-50 placeholder-neutral-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition duration-150 ease-in-out sm:text-sm" 
                        placeholder="Masukkan username">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-neutral-700 mb-1">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-400">
                        <i class="ph-bold ph-lock-key"></i>
                    </span>
                    <input type="password" name="password" id="password" required 
                        class="block w-full pl-10 pr-3 py-3 border border-neutral-300 rounded-xl leading-5 bg-neutral-50 placeholder-neutral-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition duration-150 ease-in-out sm:text-sm" 
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-300 transform hover:-translate-y-1">
                MASUK DASHBOARD
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-xs text-neutral-400">&copy; <?= date('Y') ?> <?= esc($site['site_name'] ?? "Yayasan Mabadi'ul Ihsan") ?>. All rights reserved.</p>
        </div>
    </div>

</body>
</html>