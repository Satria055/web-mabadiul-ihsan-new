<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<?php
    // --- Helper Pengecekan File Fisik FCPATH ---
    $logoName = $unit['logo'] ?? 'default-logo.png';
    $hasLogo = ($logoName != 'default-logo.png' && file_exists(FCPATH . 'uploads/units/' . $logoName));

    $headName = $unit['headmaster_photo'] ?? 'default-head.jpg';
    $hasHeadPhoto = ($headName != 'default-head.jpg' && file_exists(FCPATH . 'uploads/units/' . $headName));

    // Tambahan pengecekan Hero Image
    $heroName = $unit['hero_image'] ?? 'default-hero.jpg';
    $hasHero = ($heroName != 'default-hero.jpg' && file_exists(FCPATH . 'uploads/units/' . $heroName));
?>

<div class="relative pt-40 md:pt-48 pb-24 overflow-hidden bg-primary-dark flex items-center min-h-[50vh]">
    
    <div class="absolute inset-0 z-0">
        <?php if($hasHero): ?>
            <img src="<?= base_url('uploads/units/' . $heroName) ?>" alt="<?= esc($unit['name'] ?? 'Banner') ?>" class="w-full h-full object-cover">
        <?php else: ?>
            <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover">
        <?php endif; ?>
        
        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark via-primary-dark/80 to-primary-dark/40"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20">
        <div class="flex flex-col md:flex-row items-center gap-8 max-w-5xl mx-auto">
            
            <div class="w-32 h-32 md:w-48 md:h-48 bg-white rounded-3xl shadow-2xl p-6 flex items-center justify-center shrink-0 rotate-3 group hover:rotate-0 transition-transform duration-500 animate-fade-in-up">
                <?php if($hasLogo): ?>
                    <img src="<?= base_url('uploads/units/' . $logoName) ?>" class="w-full h-full object-contain group-hover:scale-110 transition-transform">
                <?php else: ?>
                    <i class="ph-fill ph-buildings text-6xl text-neutral-300"></i>
                <?php endif; ?>
            </div>
            
            <div class="text-center md:text-left animate-fade-in-up delay-100">
                <span class="inline-flex items-center gap-2 px-3 py-1 bg-secondary text-primary-dark text-xs font-bold uppercase tracking-wider rounded-md mb-4 shadow-sm">
                    <i class="ph-fill <?= (isset($unit['type']) && $unit['type'] == 'formal') ? 'ph-student' : 'ph-mosque' ?>"></i>
                    <?= (isset($unit['type']) && $unit['type'] == 'formal') ? 'Sekolah Formal' : 'Program Kepesantrenan' ?>
                </span>
                
                <h1 class="font-serif text-3xl md:text-5xl font-bold text-white mb-2 leading-tight drop-shadow-md">
                    <?= esc($unit['name'] ?? 'Nama Unit') ?>
                </h1>
                <p class="text-white/80 text-lg font-light flex items-center justify-center md:justify-start gap-2">
                    <i class="ph-fill ph-map-pin text-secondary"></i> Yayasan Mabadi'ul Ihsan
                </p>
            </div>
            
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <div class="flex flex-col lg:flex-row gap-12 max-w-6xl mx-auto">
        
        <aside class="lg:w-1/3 space-y-8 order-2 lg:order-1">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200 text-center relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-br from-primary to-primary-dark opacity-10"></div>
                
                <div class="w-28 h-28 mx-auto bg-white rounded-full border-4 border-white shadow-lg overflow-hidden relative z-10 mb-4 group-hover:scale-105 transition-transform">
                     <?php if($hasHeadPhoto): ?>
                        <img src="<?= base_url('uploads/units/' . $headName) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-neutral-400 bg-neutral-100"><i class="ph-fill ph-user text-4xl"></i></div>
                    <?php endif; ?>
                </div>
                
                <h3 class="font-bold text-lg text-neutral-800"><?= esc($unit['headmaster_name'] ?? '-') ?></h3>
                <p class="text-xs text-secondary font-bold uppercase tracking-wider mb-4">Kepala Sekolah / Mudir</p>
                
                <div class="text-sm text-neutral-500 italic px-4">
                    "Mari bergabung bersama kami untuk mencetak generasi yang cerdas dan berakhlakul karimah."
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-neutral-200 overflow-hidden">
                <div class="p-5 bg-neutral-50 border-b border-neutral-200">
                    <h3 class="font-serif font-bold text-lg text-neutral-800">Unit Lainnya</h3>
                </div>
                <div class="divide-y divide-neutral-100">
                    <?php if(!empty($other_units)): ?>
                        <?php foreach($other_units as $other): 
                            $otherLogo = $other['logo'] ?? 'default-logo.png';
                            $hasOtherLogo = ($otherLogo != 'default-logo.png' && file_exists(FCPATH . 'uploads/units/' . $otherLogo));
                        ?>
                            <a href="<?= base_url('pendidikan/' . ($other['slug'] ?? '')) ?>" class="flex items-center gap-3 p-4 hover:bg-neutral-50 transition-colors group">
                                <div class="w-10 h-10 rounded-lg bg-white border border-neutral-100 flex items-center justify-center shrink-0 p-1">
                                    <?php if($hasOtherLogo): ?>
                                        <img src="<?= base_url('uploads/units/' . $otherLogo) ?>" class="w-full h-full object-contain">
                                    <?php else: ?>
                                        <i class="ph-fill ph-buildings text-neutral-300"></i>
                                    <?php endif; ?>
                                </div>
                                <span class="text-sm font-medium text-neutral-600 group-hover:text-primary transition-colors line-clamp-1">
                                    <?= esc($other['name'] ?? '') ?>
                                </span>
                                <i class="ph-bold ph-caret-right ml-auto text-xs text-neutral-300 group-hover:text-primary"></i>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <?php 
                // link pendaftaran global
                $linkDaftar = !empty($site['url_registration']) ? $site['url_registration'] : base_url('pendaftaran'); 
            ?>
            <div class="bg-secondary/10 border border-secondary/20 p-8 rounded-2xl text-center">
                <h3 class="font-bold text-xl text-primary-dark mb-2">Ingin Mendaftar?</h3>
                <p class="text-neutral-600 text-sm mb-6">Pendaftaran peserta didik baru telah dibuka.</p>
                <a href="<?= esc($linkDaftar) ?>" class="inline-block px-6 py-3 bg-secondary text-white font-bold rounded-full shadow-lg shadow-secondary/30 hover:bg-secondary-dark hover:-translate-y-1 transition-all">
                    Daftar Sekarang
                </a>
            </div>

        </aside>

        <article class="lg:w-2/3 space-y-12 order-1 lg:order-2">
            
            <section>
                <div class="flex items-center gap-3 mb-6 border-b border-neutral-100 pb-4">
                    <span class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xl">
                        <i class="ph-fill ph-book-open-text"></i>
                    </span>
                    <h2 class="font-serif text-2xl font-bold text-neutral-800">Profil Lembaga</h2>
                </div>
                
                <div class="prose prose-lg max-w-none text-neutral-600 prose-headings:font-serif prose-headings:text-primary prose-a:text-secondary hover:prose-a:underline">
                    <?= $unit['description'] ?? '<p>Belum ada deskripsi profil.</p>' ?>
                </div>
            </section>

            <?php if(!empty($unit['facilities'])): ?>
            <section class="bg-neutral-50 p-8 rounded-3xl border border-neutral-200">
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-10 h-10 rounded-full bg-secondary/10 text-secondary flex items-center justify-center text-xl">
                        <i class="ph-fill ph-star"></i>
                    </span>
                    <h2 class="font-serif text-2xl font-bold text-neutral-800">Fasilitas & Keunggulan</h2>
                </div>
                
                <div class="prose prose-lg max-w-none text-neutral-600">
                    <?= $unit['facilities'] ?>
                </div>
            </section>
            <?php endif; ?>

        </article>

    </div>
</div>

<?= $this->endSection() ?>