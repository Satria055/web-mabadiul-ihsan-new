<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Mitra">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm animate-fade-in-down">
            <i class="ph-fill ph-handshake"></i> Jaringan Kemitraan
        </div>
        
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md animate-fade-in-up">
            Mitra & <span class="text-secondary">Kerjasama</span>
        </h1>
        
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed animate-fade-in-up delay-100">
            Bersinergi membangun pendidikan berkualitas melalui kerjasama strategis dengan berbagai instansi dan lembaga.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-20">
    <?php if(empty($partners)): ?>
        <div class="flex flex-col items-center justify-center text-center py-16">
            <i class="ph-fill ph-handshake text-6xl text-neutral-200 mb-4"></i>
            <p class="text-neutral-500 font-medium">Belum ada data mitra yang dipublikasikan.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8">
            <?php foreach($partners as $p): 
                // Proteksi gambar hilang menggunakan FCPATH
                $logoName = $p['logo'] ?? 'default-logo.png';
                $hasLogo = ($logoName != 'default-logo.png' && file_exists(FCPATH . 'uploads/partners/' . $logoName));
            ?>
                <div class="bg-white p-6 rounded-2xl border border-neutral-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center text-center group h-full">
                    
                    <div class="h-24 w-full flex items-center justify-center mb-6">
                        <?php if($hasLogo): ?>
                            <img src="<?= base_url('uploads/partners/' . $logoName) ?>" 
                                 class="max-h-full max-w-full object-contain group-hover:scale-110 transition-transform duration-500"
                                 alt="<?= esc($p['name'] ?? 'Logo Mitra') ?>">
                        <?php else: ?>
                            <i class="ph-fill ph-image-broken text-4xl text-neutral-300"></i>
                        <?php endif; ?>
                    </div>
                    
                    <h3 class="font-bold text-neutral-800 mb-2"><?= esc($p['name'] ?? 'Nama Mitra') ?></h3>
                    
                    <div class="mt-auto pt-4 w-full">
                        <?php if(!empty($p['url'])): ?>
                            <a href="<?= esc($p['url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-bold text-primary border border-primary/20 bg-primary/5 px-4 py-2 rounded-full hover:bg-primary hover:text-white transition-all w-full justify-center">
                                <i class="ph-bold ph-link"></i> Kunjungi Web
                            </a>
                        <?php else: ?>
                            <span class="inline-block text-[10px] font-bold text-neutral-400 bg-neutral-100 px-3 py-1 rounded-full">
                                Partner Resmi
                            </span>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>