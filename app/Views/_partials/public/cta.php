<?php 
    // Menyiapkan variabel tautan
    $linkDaftar = !empty($site['url_registration']) ? $site['url_registration'] : base_url('pendaftaran');
    $linkBrosur = !empty($site['url_brochure']) ? $site['url_brochure'] : '#'; 
?>
<section class="relative py-24 bg-primary overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <i class="ph-fill ph-mosque text-[400px] absolute -right-20 -bottom-20 rotate-12 text-white"></i>
    </div>
    
    <div class="absolute inset-0 bg-gradient-to-r from-primary-dark/90 to-primary/80 z-0"></div>

    <div class="container relative z-10 mx-auto px-4 text-center">
        <h2 class="font-serif text-3xl md:text-5xl font-bold text-white mb-6 leading-tight">
            <?= $landing['cta_title'] ?? "Mari Bergabung Menjadi Bagian Keluarga Besar" ?>
        </h2>
        
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto font-light">
            <?= $landing['cta_subtitle'] ?? "Wujudkan cita-cita buah hati Anda dengan pendidikan yang menyeimbangkan kecerdasan intelektual dan kemuliaan akhlak." ?>
        </p>

        <div class="flex flex-col md:flex-row gap-4 justify-center items-center">
            <a href="<?= esc($linkDaftar) ?>" class="w-full md:w-auto px-8 py-4 bg-secondary hover:bg-secondary-light text-neutral-900 font-bold rounded-full shadow-[0_0_30px_rgba(212,175,55,0.4)] transition-all transform hover:-translate-y-1 flex justify-center items-center gap-2">
                <i class="ph-bold ph-pencil-simple-line"></i> DAFTAR <?= $landing['cta_btn_text'] ?? "DAFTAR SEKARANG" ?>
            </a>
            
            <a href="<?= esc($linkBrosur) ?>" target="_blank" class="w-full md:w-auto px-8 py-4 bg-transparent border-2 border-white/30 hover:bg-white hover:text-primary text-white font-bold rounded-full transition-all flex justify-center items-center gap-2">
                <i class="ph-bold ph-download-simple"></i> UNDUH BROSUR
            </a>
        </div>
    </div>
</section>