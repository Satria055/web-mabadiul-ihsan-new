<section class="py-16 bg-white border-t border-neutral-100">
    <div class="container mx-auto px-4 text-center">
        <p class="text-xs font-bold text-neutral-400 uppercase tracking-[0.2em] mb-8">Didukung oleh</p>
        
        <?php if(!empty($home_partners)): ?>
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12 lg:gap-16 transition-all duration-500">
                <?php foreach($home_partners as $p): ?>
                    <div class="w-24 h-16 md:w-32 md:h-20 flex items-center justify-center">
                        <img src="<?= base_url('uploads/partners/' . $p['logo']) ?>" 
                             alt="<?= esc($p['name']) ?>" 
                             class="max-h-full max-w-full object-contain hover:scale-110 transition-transform duration-300"
                             title="<?= esc($p['name']) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-10">
                <a href="<?= base_url('kemitraan') ?>" class="text-xs font-bold text-primary hover:text-secondary transition-colors inline-flex items-center gap-1">
                    Lihat Selengkapnya <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>