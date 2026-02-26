<section class="py-20 bg-white border-b border-neutral-100">
    <div class="container mx-auto px-4">
        
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4">
            <div class="max-w-2xl">
                <h4 class="text-secondary font-bold tracking-widest uppercase mb-2 text-sm">Hall of Fame</h4>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-primary mb-4">Jejak Prestasi Santri</h2>
                <p class="text-neutral-500 font-light">Bukti nyata dedikasi kami dalam mencetak generasi unggul di berbagai bidang kompetisi tingkat regional hingga nasional.</p>
            </div>
            <a href="<?= base_url('prestasi') ?>" class="hidden md:inline-flex items-center gap-2 text-primary font-semibold hover:text-secondary transition-colors">
                Lihat Semua Prestasi <i class="ph-bold ph-arrow-right"></i>
            </a>
        </div>

        <div class="flex overflow-x-auto md:grid md:grid-cols-3 gap-6 pb-8 md:pb-0 snap-x snap-mandatory scrollbar-hide">
            
            <?php if(!empty($home_achievements)): ?>
                <?php foreach($home_achievements as $item): ?>
                <div class="min-w-[85%] md:min-w-0 snap-center bg-white rounded-xl border border-neutral-100 shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden group">
                    <div class="relative h-48 overflow-hidden">
                        <?php if($item['image']): ?>
                            <img src="<?= base_url('uploads/achievements/'.$item['image']) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <?php else: ?>
                            <div class="absolute inset-0 bg-neutral-200 flex items-center justify-center group-hover:scale-110 transition-transform duration-700">
                                <i class="ph-fill ph-trophy text-5xl text-neutral-300"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        
                        <div class="absolute top-4 left-4 bg-secondary text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-md">
                            <?= esc($item['rank_badge']) ?>
                        </div>

                        <div class="absolute bottom-4 left-4 text-white">
                            <i class="ph-fill ph-medal text-3xl text-secondary drop-shadow-md"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-serif text-lg font-bold text-neutral-800 mb-2 group-hover:text-primary transition-colors line-clamp-2">
                            <?= esc($item['title']) ?>
                        </h3>
                        <p class="text-sm text-neutral-500 mb-4 line-clamp-2">
                            <?= esc($item['description']) ?>
                        </p>
                        <div class="flex items-center gap-2 text-xs text-neutral-400 font-medium">
                            <i class="ph-fill ph-calendar"></i> <?= date('d M Y', strtotime($item['event_date'])) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="w-full text-center py-10 col-span-3 text-neutral-400">Belum ada data prestasi.</div>
            <?php endif; ?>

        </div>

        <div class="mt-4 text-center md:hidden">
            <a href="<?= base_url('prestasi') ?>" class="inline-flex items-center gap-2 text-sm text-primary font-bold">
                Lihat Semua <i class="ph-bold ph-arrow-right"></i>
            </a>
        </div>
    </div>
</section>