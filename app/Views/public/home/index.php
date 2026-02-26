<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

    <section class="relative h-[90vh] md:h-screen flex items-center justify-center overflow-hidden w-full bg-primary-dark">
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover object-top z-0">
             <source src="<?= base_url($landing['hero_video_url'] ?? 'assets/videos/hero.mp4') ?>" type="video/mp4">
             <div class="absolute inset-0 bg-neutral-900"></div> 
        </video>
        
        <div class="absolute inset-0 bg-gradient-to-b from-neutral-900/80 via-neutral-900/60 to-neutral-900/90 z-10"></div>

        <div class="relative z-20 text-center px-4 max-w-5xl mx-auto -mt-10 md:mt-0 mb-20 md:mb-0"> 
            <span class="inline-block py-1.5 px-4 rounded-full bg-white/5 backdrop-blur-md border border-white/10 text-secondary text-xs md:text-sm font-bold tracking-widest uppercase mb-6 animate-fade-in-down">
                Selamat Datang di <?= $site['site_name'] ?? "Mabadi'ul Ihsan" ?>
            </span>
            <h1 class="font-serif text-4xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-6 drop-shadow-xl">
                <?= $landing['hero_title'] ?? "Menyatukan Tradisi Pesantren & Pendidikan Modern" ?>
            </h1>
            <p class="font-sans text-neutral-200 text-sm md:text-lg mb-10 max-w-3xl mx-auto leading-relaxed opacity-90 font-light">
                <?= $landing['hero_subtitle'] ?? "Di sini, setiap siswa dibina menjadi pribadi berkarakter, cerdas, dan siap bersaing." ?>
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center items-center">
                <a href="#" class="px-8 py-3.5 bg-secondary hover:bg-secondary-light text-neutral-900 font-bold rounded-full transition-all duration-300 shadow-[0_0_25px_rgba(212,175,55,0.3)] flex items-center gap-2 group">
                    <i class="ph-bold ph-book-open group-hover:rotate-12 transition-transform"></i> Pendaftaran
                </a>
                <a href="<?= esc($site['link_youtube'] ?? '#') ?>" target="_blank" class="px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white font-bold rounded-full backdrop-blur-md border border-white/30 transition-all duration-300 flex items-center gap-2 group">
                    <i class="ph-fill ph-play-circle text-xl text-red-500 group-hover:scale-110 transition-transform"></i> See On Youtube
                </a>
            </div>
        </div>
    </section>

    <?= $this->include('public/home/floating_cards') ?>
    <?= $this->include('public/home/stats') ?>
    
    <?= $this->include('public/home/units', [
        'formal_units' => $home_formal ?? [],
        'nonformal_units' => $home_nonformal ?? []
    ]) ?>
    
    <?= $this->include('public/home/achievements') ?>
    <?= $this->include('public/home/news') ?>
    <?= $this->include('public/home/partners') ?>
    <?= $this->include('public/home/admission') ?>
    <?= $this->include('public/home/testimonials') ?>

<?= $this->endSection() ?>