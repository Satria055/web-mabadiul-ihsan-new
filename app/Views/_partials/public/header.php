<header 
    id="main-navbar"
    x-data="{ 
        mobileMenuOpen: false, 
        scrolled: false 
    }" 
    @scroll.window="scrolled = (window.pageYOffset > 20)"
    @turbo:click.window="mobileMenuOpen = false"
    :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-md' : 'bg-white'"
    class="fixed top-0 w-full z-50 transition-all duration-300 border-b border-neutral-100"
>
    <?php 
        // Mengatur link pendaftaran global
        $linkDaftar = !empty($site['url_registration']) ? $site['url_registration'] : base_url('pendaftaran'); 
    ?>

    <div class="hidden md:block bg-primary-dark text-white text-xs transition-all duration-500 overflow-hidden"
         :class="scrolled ? 'max-h-0 opacity-0' : 'max-h-12 opacity-100 py-2'">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-4 opacity-90">
                <span class="flex items-center gap-1 hover:text-secondary transition-colors cursor-default">
                    <i class="ph ph-map-pin text-secondary"></i> <?= esc($site['address'] ?? 'Alamat belum diatur') ?>
                </span>
                <span class="flex items-center gap-1 hover:text-secondary transition-colors cursor-default">
                    <i class="ph ph-envelope text-secondary"></i> <?= esc($site['email'] ?? 'info@mabadiulihsan.sch.id') ?>
                </span>
            </div>

            <div class="flex items-center gap-5">
                <div class="flex gap-3 border-r border-white/20 pr-4">
                    <a href="<?= esc($site['url_elearning'] ?? '#') ?>" target="_blank" class="hover:text-secondary transition-colors">E-Learning</a>
                    <a href="<?= base_url('siakad') ?>" class="hover:text-secondary transition-colors">Siakad</a>
                    <a href="https://silabor.my.id" class="hover:text-secondary transition-colors">i-Lab</a>
                    <a href="#" class="hover:text-secondary transition-colors">E-Journal</a>
                    <a href="#" class="hover:text-secondary transition-colors">E-Perpus</a>
                </div>
                
                <div class="flex gap-3 text-sm">
                    <?php if(!empty($site['link_whatsapp'])): ?><a href="<?= esc($site['link_whatsapp']) ?>" target="_blank" class="hover:text-secondary"><i class="ph-fill ph-whatsapp-logo"></i></a><?php endif; ?>
                    <?php if(!empty($site['link_instagram'])): ?><a href="<?= esc($site['link_instagram']) ?>" target="_blank" class="hover:text-secondary"><i class="ph-fill ph-instagram-logo"></i></a><?php endif; ?>
                    <?php if(!empty($site['link_facebook'])): ?><a href="<?= esc($site['link_facebook']) ?>" target="_blank" class="hover:text-secondary"><i class="ph-fill ph-facebook-logo"></i></a><?php endif; ?>
                    <?php if(!empty($site['link_youtube'])): ?><a href="<?= esc($site['link_youtube']) ?>" target="_blank" class="hover:text-secondary"><i class="ph-fill ph-youtube-logo"></i></a><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <nav class="container mx-auto px-4 transition-all duration-300" :class="scrolled ? 'py-3 md:py-3.5' : 'py-4 md:py-5'">
        <div class="flex justify-between items-center">
            
            <a href="<?= base_url() ?>" class="flex items-center gap-3 group">
                <?php if(!empty($site['site_logo'])): ?>
                    <img src="<?= base_url('uploads/settings/' . $site['site_logo']) ?>" alt="Logo <?= esc($site['site_name'] ?? '') ?>" 
                         class="transition-all duration-300 object-contain"
                         :class="scrolled ? 'h-10 md:h-12' : 'h-12 md:h-16'">
                <?php else: ?>
                    <div class="bg-primary rounded-lg flex items-center justify-center text-secondary shadow-lg group-hover:bg-secondary group-hover:text-primary transition-all duration-300"
                         :class="scrolled ? 'w-9 h-9 md:w-10 md:h-10' : 'w-10 h-10 md:w-12 md:h-12'">
                        <i class="ph-fill ph-mosque" :class="scrolled ? 'text-xl' : 'text-2xl'"></i>
                    </div>
                    <div class="flex flex-col transition-all duration-300">
                        <span class="font-serif font-bold text-primary leading-tight group-hover:text-primary-light transition-all duration-300"
                              :class="scrolled ? 'text-lg md:text-xl' : 'text-lg md:text-2xl'">
                            <?= esc($site['site_name'] ?? "Mabadi'ul Ihsan") ?>
                        </span>
                        <span class="text-[10px] md:text-xs text-neutral-500 tracking-widest uppercase transition-all duration-300"
                              :class="scrolled ? 'hidden' : 'hidden md:block'">
                            Islamic Boarding School
                        </span>
                    </div>
                <?php endif; ?>
            </a>

            <div class="hidden lg:flex items-center gap-6 font-sans font-medium text-sm text-neutral-700">
                <a href="<?= base_url() ?>" class="hover:text-primary transition-colors">Beranda</a>
                <a href="<?= base_url('profil/tentang-kami') ?>" class="hover:text-primary transition-colors">Profil</a>

                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="flex items-center gap-1 hover:text-primary transition-colors py-2 focus:outline-none">
                        Pendidikan <i class="ph-bold ph-caret-down text-xs transition-transform" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2"
                         class="absolute top-full -left-10 w-64 bg-white shadow-xl rounded-b-lg border-t-4 border-secondary overflow-hidden py-2 z-50">
                        
                        <a href="<?= base_url('pendidikan') ?>" class="block px-4 py-3 bg-neutral-50 text-center text-xs font-bold text-primary uppercase tracking-wider hover:bg-primary hover:text-white transition-colors">
                            Lihat Semua Unit
                        </a>

                        <?php if(!empty($navbar_formal)): ?>
                            <div class="border-t border-neutral-100 my-1"></div>
                            <span class="block px-4 py-2 text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Formal</span>
                            <?php foreach($navbar_formal as $navUnit): ?>
                                <a href="<?= base_url('pendidikan/' . $navUnit['slug']) ?>" class="block px-4 py-2 text-sm text-neutral-600 hover:bg-neutral-50 hover:text-primary transition-colors">
                                    <?= esc($navUnit['name']) ?>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if(!empty($navbar_nonformal)): ?>
                            <div class="border-t border-neutral-100 my-1"></div>
                            <span class="block px-4 py-2 text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Non-Formal</span>
                            <?php foreach($navbar_nonformal as $navUnit): ?>
                                <a href="<?= base_url('pendidikan/' . $navUnit['slug']) ?>" class="block px-4 py-2 text-sm text-neutral-600 hover:bg-neutral-50 hover:text-primary transition-colors">
                                    <?= esc($navUnit['name']) ?>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <a href="<?= base_url('program') ?>" class="hover:text-primary transition-colors">Program</a>
                <a href="<?= base_url('prestasi') ?>" class="hover:text-primary transition-colors">Prestasi</a>
                <a href="<?= base_url('kemitraan') ?>" class="hover:text-primary transition-colors">Kemitraan</a>
                <a href="<?= base_url('berita') ?>" class="hover:text-primary transition-colors">Berita</a>
                <a href="<?= base_url('galeri') ?>" class="hover:text-primary transition-colors">Galeri</a>
                <a href="<?= base_url('testimoni') ?>" class="hover:text-primary transition-colors">Testimoni</a>
                <a href="<?= base_url('kontak') ?>" class="hover:text-primary transition-colors">Kontak</a>

                <a href="<?= esc($linkDaftar) ?>" class="ml-4 px-6 py-2 bg-secondary hover:bg-secondary-dark text-white font-semibold rounded-full shadow-lg transform hover:-translate-y-0.5 transition-all flex items-center gap-2">
                    <i class="ph-bold ph-pencil-simple"></i> Daftar
                </a>
            </div>

            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-neutral-800 hover:text-primary focus:outline-none">
                <i class="ph ph-list text-3xl" x-show="!mobileMenuOpen" x-cloak></i>
                <i class="ph ph-x text-3xl" x-show="mobileMenuOpen" x-cloak></i>
            </button>
        </div>
    </nav>

    <div x-show="mobileMenuOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="lg:hidden bg-white border-t border-neutral-100 shadow-xl overflow-y-auto max-h-[85vh]">
        
        <div class="flex flex-col p-4 space-y-2 font-medium text-neutral-700">
            <a href="<?= base_url() ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Beranda</a>
            <a href="<?= base_url('profil/tentang-kami') ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Profil Yayasan</a>

            <div x-data="{ subOpen: false }">
                <button @click="subOpen = !subOpen" class="w-full flex justify-between items-center px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary transition-colors">
                    Unit Pendidikan <i class="ph-bold ph-caret-down transition-transform" :class="subOpen ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="subOpen" x-cloak class="pl-4 space-y-1 bg-neutral-50 rounded-lg py-2 mt-1">
                    <a href="<?= base_url('pendidikan') ?>" class="block px-4 py-2 text-xs font-bold text-primary uppercase">Lihat Semua Unit</a>

                    <?php if(!empty($navbar_formal)): ?>
                        <span class="block px-4 py-1 text-[10px] font-bold text-neutral-400 uppercase tracking-wider mt-2">Formal</span>
                        <?php foreach($navbar_formal as $navUnit): ?>
                            <a href="<?= base_url('pendidikan/' . $navUnit['slug']) ?>" class="block px-4 py-2 text-sm text-neutral-600 hover:text-primary">
                                <?= esc($navUnit['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if(!empty($navbar_nonformal)): ?>
                        <span class="block px-4 py-1 text-[10px] font-bold text-neutral-400 uppercase tracking-wider mt-2">Non-Formal</span>
                        <?php foreach($navbar_nonformal as $navUnit): ?>
                            <a href="<?= base_url('pendidikan/' . $navUnit['slug']) ?>" class="block px-4 py-2 text-sm text-neutral-600 hover:text-primary">
                                <?= esc($navUnit['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <a href="<?= base_url('program') ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Program</a>
            <a href="<?= base_url('prestasi') ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Prestasi</a>
            <a href="<?= base_url('kemitraan') ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Kemitraan</a>
            <a href="<?= base_url('berita') ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Berita</a>
            <a href="<?= base_url('galeri') ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Galeri</a>
            <a href="<?= base_url('testimoni') ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Testimoni</a>
            <a href="<?= base_url('kontak') ?>" class="block px-4 py-3 rounded-lg hover:bg-neutral-50 hover:text-primary">Kontak</a>
            
            <a href="<?= esc($linkDaftar) ?>" class="mt-4 block text-center w-full px-6 py-3 bg-secondary text-primary-dark font-bold rounded-lg shadow-md">
                Daftar Sekarang
            </a>

            <div class="mt-6 pt-4 border-t border-neutral-200">
                <span class="block px-4 py-2 text-[10px] font-bold text-neutral-400 uppercase tracking-wider mb-1">Portal Akademik</span>
                
                <div class="grid grid-cols-2 gap-2 px-2">
                    <a href="<?= esc($site['url_elearning'] ?? '#') ?>" target="_blank" class="flex flex-col items-center justify-center gap-1 py-3 bg-neutral-50 rounded-xl text-xs font-bold text-neutral-600 hover:text-primary hover:bg-primary/5 transition-colors border border-neutral-100">
                        <i class="ph-fill ph-monitor-play text-xl text-neutral-400"></i> E-Learning
                    </a>
                    <a href="<?= base_url('siakad') ?>" class="flex flex-col items-center justify-center gap-1 py-3 bg-neutral-50 rounded-xl text-xs font-bold text-neutral-600 hover:text-primary hover:bg-primary/5 transition-colors border border-neutral-100">
                        <i class="ph-fill ph-student text-xl text-neutral-400"></i> Siakad
                    </a>
                    <a href="#" class="flex flex-col items-center justify-center gap-1 py-3 bg-neutral-50 rounded-xl text-xs font-bold text-neutral-600 hover:text-primary hover:bg-primary/5 transition-colors border border-neutral-100">
                        <i class="ph-fill ph-flask text-xl text-neutral-400"></i> i-Lab
                    </a>
                    <a href="#" class="flex flex-col items-center justify-center gap-1 py-3 bg-neutral-50 rounded-xl text-xs font-bold text-neutral-600 hover:text-primary hover:bg-primary/5 transition-colors border border-neutral-100">
                        <i class="ph-fill ph-books text-xl text-neutral-400"></i> E-Perpus
                    </a>
                </div>

                <div class="flex items-center justify-center gap-5 mt-6 pb-4 text-2xl text-neutral-300">
                    <?php if(!empty($site['link_whatsapp'])): ?><a href="<?= esc($site['link_whatsapp']) ?>" target="_blank" class="hover:text-[#25D366] transition-colors"><i class="ph-fill ph-whatsapp-logo"></i></a><?php endif; ?>
                    <?php if(!empty($site['link_instagram'])): ?><a href="<?= esc($site['link_instagram']) ?>" target="_blank" class="hover:text-[#E4405F] transition-colors"><i class="ph-fill ph-instagram-logo"></i></a><?php endif; ?>
                    <?php if(!empty($site['link_facebook'])): ?><a href="<?= esc($site['link_facebook']) ?>" target="_blank" class="hover:text-[#1877F2] transition-colors"><i class="ph-fill ph-facebook-logo"></i></a><?php endif; ?>
                    <?php if(!empty($site['link_youtube'])): ?><a href="<?= esc($site['link_youtube']) ?>" target="_blank" class="hover:text-[#FF0000] transition-colors"><i class="ph-fill ph-youtube-logo"></i></a><?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</header>