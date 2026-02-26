<section class="py-24 bg-neutral-50 border-t border-neutral-100">
    <div class="container mx-auto px-4">
        
        <div class="text-center mb-16">
            <h4 class="text-secondary font-bold tracking-widest uppercase mb-3 text-sm">Apa Kata Mereka</h4>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-primary mb-4">Suara Hati Wali Santri & Alumni</h2>
        </div>

        <?php if(!empty($home_testimonials)): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach($home_testimonials as $testi): 
                    $avatar = (!empty($testi['avatar']) && $testi['avatar'] != 'default-avatar.png' && file_exists(FCPATH . 'uploads/testimonials/' . $testi['avatar'])) 
                              ? base_url('uploads/testimonials/' . $testi['avatar']) 
                              : null;
                ?>
                    <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 relative flex flex-col h-full">
                        <div class="text-secondary text-4xl absolute top-6 left-6 opacity-20">
                            <i class="ph-fill ph-quotes"></i>
                        </div>
                        <p class="text-neutral-600 italic mb-8 relative z-10 leading-relaxed pt-6 flex-grow">
                            "<?= esc($testi['content']) ?>"
                        </p>
                        <div class="flex items-center gap-4 mt-auto">
                            <div class="w-12 h-12 rounded-full bg-neutral-200 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                <?php if($avatar): ?>
                                    <img src="<?= $avatar ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <i class="ph-fill ph-user text-3xl text-neutral-400"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary text-sm line-clamp-1"><?= esc($testi['name']) ?></h4>
                                <span class="text-xs text-neutral-400 font-medium uppercase tracking-wide line-clamp-1"><?= esc($testi['role']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-12">
                <a href="<?= base_url('testimoni') ?>" class="inline-block px-8 py-3 bg-white border-2 border-primary text-primary font-bold rounded-full hover:bg-primary hover:text-white transition-all shadow-sm">
                    Lihat Semua Testimoni
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>