<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Testimoni">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm">
            <i class="ph-fill ph-quotes"></i> Ulasan & Kesan
        </div>
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md">
            Kata <span class="text-secondary">Mereka</span>
        </h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed">
            Suara hati, kesan, dan pesan dari wali santri, alumni, serta masyarakat tentang lembaga pendidikan kami.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-20">
    <?php if(empty($testimonials)): ?>
        <div class="text-center py-20 bg-neutral-50 rounded-3xl border border-dashed border-neutral-200">
            <i class="ph-fill ph-quotes text-5xl text-neutral-300 mb-3"></i>
            <p class="text-neutral-500 font-medium">Belum ada ulasan yang dipublikasikan.</p>
        </div>
    <?php else: ?>
        <div class="columns-1 md:columns-2 lg:columns-3 gap-8 space-y-8">
            <?php foreach($testimonials as $testi): 
                // Pengecekan aman untuk foto profil
                $avatar = (!empty($testi['avatar']) && $testi['avatar'] != 'default-avatar.png' && file_exists(FCPATH . 'uploads/testimonials/' . $testi['avatar'])) 
                          ? base_url('uploads/testimonials/' . $testi['avatar']) 
                          : null;
            ?>
                <div class="break-inside-avoid bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-neutral-100 relative">
                    
                    <div class="text-secondary/20 text-5xl absolute top-6 right-6">
                        <i class="ph-fill ph-quotes"></i>
                    </div>
                    
                    <div class="flex gap-1 text-secondary mb-6 relative z-10 text-sm">
                        <i class="ph-fill ph-star"></i>
                        <i class="ph-fill ph-star"></i>
                        <i class="ph-fill ph-star"></i>
                        <i class="ph-fill ph-star"></i>
                        <i class="ph-fill ph-star"></i>
                    </div>

                    <p class="text-neutral-600 italic mb-8 relative z-10 leading-relaxed">
                        "<?= esc($testi['content']) ?>"
                    </p>
                    
                    <div class="flex items-center gap-4 mt-auto border-t border-neutral-100 pt-6">
                        <div class="w-12 h-12 rounded-full bg-neutral-100 border border-neutral-200 overflow-hidden flex-shrink-0 flex items-center justify-center">
                            <?php if($avatar): ?>
                                <img src="<?= $avatar ?>" class="w-full h-full object-cover" alt="Foto Profil">
                            <?php else: ?>
                                <i class="ph-fill ph-user text-2xl text-neutral-400"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-neutral-800 text-sm"><?= esc($testi['name']) ?></h4>
                            <span class="text-xs text-primary font-bold uppercase tracking-wide"><?= esc($testi['role']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>