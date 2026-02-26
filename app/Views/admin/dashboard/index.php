<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

    <div class="bg-primary-dark rounded-3xl p-8 mb-8 shadow-lg relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="absolute inset-0 bg-[url('<?= base_url('assets/img/arabic.png') ?>')] opacity-10 pointer-events-none"></div>
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-secondary rounded-full blur-[80px] opacity-20 pointer-events-none"></div>
        
        <div class="relative z-10 text-white">
            <span class="inline-block px-3 py-1 bg-white/10 rounded-full text-xs font-bold tracking-wider mb-3 backdrop-blur-sm border border-white/20">
                <i class="ph-fill ph-calendar-blank"></i> <?= date('d F Y') ?>
            </span>
            
            <h2 class="font-serif text-3xl font-bold mb-2 flex items-center gap-3">
                Selamat Datang, <?= session()->get('name') ?>! <i class="ph-fill ph-hand-waving text-secondary"></i>
            </h2>
            
            <p class="text-white/70 max-w-xl leading-relaxed font-light">
                Ini adalah pusat kendali utama Anda. Pantau perkembangan data akademik, publikasikan berita terbaru, dan kelola konfigurasi website dengan mudah.
            </p>
            
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="<?= base_url() ?>" target="_blank" class="px-6 py-3 bg-secondary text-primary-dark text-sm font-bold rounded-xl shadow-[0_0_20px_rgba(212,175,55,0.3)] hover:bg-secondary-light hover:-translate-y-1 transition-all flex items-center gap-2">
                    <i class="ph-bold ph-globe-hemisphere-west text-lg"></i> Lihat Website Publik
                </a>
                <a href="<?= base_url('admin/user/edit/' . session()->get('id')) ?>" class="px-6 py-3 bg-white/10 text-white border border-white/20 text-sm font-bold rounded-xl hover:bg-white hover:text-primary-dark hover:-translate-y-1 transition-all flex items-center gap-2">
                    <i class="ph-bold ph-user-circle text-lg"></i> Pengaturan Profil
                </a>
            </div>
        </div>
        
        <div class="hidden md:flex relative z-10 shrink-0">
            <div class="w-40 h-40 bg-white/5 backdrop-blur-md rounded-full border border-white/10 flex items-center justify-center text-secondary shadow-2xl transform hover:rotate-12 transition-transform duration-500">
                <i class="ph-fill ph-mosque text-7xl"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-100 hover:shadow-xl hover:-translate-y-1 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="ph-fill ph-newspaper text-2xl"></i>
                </div>
                <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-md uppercase tracking-wider">Publikasi</span>
            </div>
            <h3 class="text-3xl font-bold text-neutral-800 mb-1"><?= $stats['posts'] ?? 0 ?></h3>
            <p class="text-sm text-neutral-500 font-medium">Berita & Artikel</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-100 hover:shadow-xl hover:-translate-y-1 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center group-hover:bg-yellow-500 group-hover:text-white transition-colors">
                    <i class="ph-fill ph-trophy text-2xl"></i>
                </div>
                <span class="text-[10px] font-bold text-yellow-600 bg-yellow-50 px-2 py-1 rounded-md uppercase tracking-wider">Penghargaan</span>
            </div>
            <h3 class="text-3xl font-bold text-neutral-800 mb-1"><?= $stats['achievements'] ?? 0 ?></h3>
            <p class="text-sm text-neutral-500 font-medium">Data Prestasi</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-100 hover:shadow-xl hover:-translate-y-1 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <i class="ph-fill ph-handshake text-2xl"></i>
                </div>
                <span class="text-[10px] font-bold text-purple-600 bg-purple-50 px-2 py-1 rounded-md uppercase tracking-wider">Jaringan</span>
            </div>
            <h3 class="text-3xl font-bold text-neutral-800 mb-1"><?= $stats['partners'] ?? 0 ?></h3>
            <p class="text-sm text-neutral-500 font-medium">Instansi Partner</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-100 hover:shadow-xl hover:-translate-y-1 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-colors">
                    <i class="ph-fill ph-envelope-simple-open text-2xl"></i>
                </div>
                <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md uppercase tracking-wider">Inbox</span>
            </div>
            <h3 class="text-3xl font-bold text-neutral-800 mb-1"><?= $stats['messages'] ?? 0 ?></h3>
            <p class="text-sm text-neutral-500 font-medium">Pesan Masuk</p>
        </div>

    </div>

    <h3 class="font-serif text-xl font-bold text-neutral-800 mb-4 flex items-center gap-2">
        <i class="ph-bold ph-lightning text-secondary"></i> Jalan Pintas
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="<?= base_url('admin/post/create') ?>" class="p-5 bg-white border border-neutral-200 rounded-2xl hover:border-primary hover:shadow-lg hover:-translate-y-1 transition-all flex flex-col items-center justify-center gap-3 group">
            <div class="w-12 h-12 rounded-full bg-neutral-50 flex items-center justify-center group-hover:bg-primary/10 transition-colors">
                <i class="ph-bold ph-pencil-simple-line text-2xl text-neutral-400 group-hover:text-primary transition-colors"></i>
            </div>
            <span class="text-sm font-bold text-neutral-700 group-hover:text-primary transition-colors">Tulis Berita</span>
        </a>
        
        <a href="<?= base_url('admin/achievement/new') ?>" class="p-5 bg-white border border-neutral-200 rounded-2xl hover:border-primary hover:shadow-lg hover:-translate-y-1 transition-all flex flex-col items-center justify-center gap-3 group">
            <div class="w-12 h-12 rounded-full bg-neutral-50 flex items-center justify-center group-hover:bg-primary/10 transition-colors">
                <i class="ph-bold ph-medal text-2xl text-neutral-400 group-hover:text-primary transition-colors"></i>
            </div>
            <span class="text-sm font-bold text-neutral-700 group-hover:text-primary transition-colors">Tambah Prestasi</span>
        </a>
        
        <a href="<?= base_url('admin/unit') ?>" class="p-5 bg-white border border-neutral-200 rounded-2xl hover:border-primary hover:shadow-lg hover:-translate-y-1 transition-all flex flex-col items-center justify-center gap-3 group">
            <div class="w-12 h-12 rounded-full bg-neutral-50 flex items-center justify-center group-hover:bg-primary/10 transition-colors">
                <i class="ph-bold ph-buildings text-2xl text-neutral-400 group-hover:text-primary transition-colors"></i>
            </div>
            <span class="text-sm font-bold text-neutral-700 group-hover:text-primary transition-colors">Kelola Unit</span>
        </a>

        <a href="<?= base_url('admin/settings') ?>" class="p-5 bg-white border border-neutral-200 rounded-2xl hover:border-primary hover:shadow-lg hover:-translate-y-1 transition-all flex flex-col items-center justify-center gap-3 group">
             <div class="w-12 h-12 rounded-full bg-neutral-50 flex items-center justify-center group-hover:bg-primary/10 transition-colors">
                <i class="ph-bold ph-sliders text-2xl text-neutral-400 group-hover:text-primary transition-colors"></i>
            </div>
            <span class="text-sm font-bold text-neutral-700 group-hover:text-primary transition-colors">Pengaturan Web</span>
        </a>
    </div>

<?= $this->endSection() ?>