<?php 
    // --- PENGAMAN ANTI-BLANK ---
    $unit = $unit ?? [];
    if (empty($unit)) return;

    $unit = (array) $unit;

    $name = $unit['name'] ?? 'Unit Pendidikan';
    $slug = $unit['slug'] ?? '#';
    $desc = !empty($unit['description']) ? strip_tags($unit['description']) : 'Deskripsi belum tersedia.';
    
    // --- HANDLE GAMBAR LOGO AMAN ---
    $logo = $unit['logo'] ?? 'default-logo.png';
    $pathFisikLogo = FCPATH . 'uploads/units/' . $logo;
    $logoUrl = ($logo != 'default-logo.png' && file_exists($pathFisikLogo)) 
               ? base_url('uploads/units/' . $logo) 
               : null;

    // --- HANDLE GAMBAR HERO (BANNER) AMAN ---
    $hero = $unit['hero_image'] ?? 'default-hero.jpg';
    $pathFisikHero = FCPATH . 'uploads/units/' . $hero;
    $heroUrl = ($hero != 'default-hero.jpg' && file_exists($pathFisikHero)) 
               ? base_url('uploads/units/' . $hero) 
               : base_url('assets/img/gedung-pesantren.jpg'); // Fallback jika kosong
    
    $linkUrl = base_url('pendidikan/' . $slug);
    
    // --- LABEL TIPE ---
    $rawType = strtolower(trim($unit['type'] ?? ''));
    $typeName = ($rawType == 'formal') ? 'Sekolah Formal' : 'Pesantren';
    $iconType = ($rawType == 'formal') ? 'ph-student' : 'ph-mosque';
?>

<div class="bg-white rounded-2xl border border-neutral-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col h-full group">
    
    <div class="h-48 bg-primary-dark flex items-center justify-center relative overflow-hidden p-6">
        
        <img src="<?= $heroUrl ?>" alt="Banner <?= esc($name) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        
        <div class="absolute inset-0 bg-primary-dark/70 group-hover:bg-primary-dark/50 transition-colors duration-500"></div>

        <div class="w-24 h-24 bg-white rounded-2xl shadow-xl p-3 flex items-center justify-center relative z-10 transform group-hover:scale-110 transition-transform duration-500 border border-white/50">
            <?php if($logoUrl): ?>
                <img src="<?= $logoUrl ?>" class="w-full h-full object-contain filter">
            <?php else: ?>
                <i class="ph-fill ph-buildings text-4xl text-neutral-300"></i>
            <?php endif; ?>
        </div>
    </div>

    <div class="p-6 flex flex-col flex-grow text-center relative z-20 bg-white">
        <span class="text-[10px] font-bold uppercase tracking-widest text-secondary mb-2">
            <?= $typeName ?>
        </span>

        <h3 class="font-serif font-bold text-xl text-neutral-800 mb-3 group-hover:text-primary transition-colors line-clamp-2">
            <a href="<?= $linkUrl ?>" class="hover:underline decoration-primary/30 underline-offset-4">
                <?= esc($name) ?>
            </a>
        </h3>
        
        <div class="text-neutral-500 text-sm mb-6 line-clamp-3 leading-relaxed flex-grow">
            <?= $desc ?>
        </div>

        <div class="pt-4 border-t border-neutral-50">
            <a href="<?= $linkUrl ?>" class="inline-flex items-center justify-center gap-2 text-sm font-bold text-primary group-hover:gap-3 transition-all">
                Lihat Profil Lengkap <i class="ph-bold ph-arrow-right"></i>
            </a>
        </div>
    </div>
</div>