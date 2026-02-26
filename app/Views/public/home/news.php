<section class="py-24 bg-white" id="berita">
    
    <div class="container mx-auto px-4 relative z-10">
        
        <div class="text-center mb-16">
            <h4 class="text-secondary font-bold tracking-widest uppercase mb-3 text-sm">Kabar Pesantren</h4>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-neutral-800 mb-4">Berita & Artikel Terkini</h2>
            <div class="w-24 h-1 bg-secondary mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <?php if(empty($latest_posts)): ?>
                <div class="col-span-3 text-center py-10">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-neutral-100 text-neutral-400 mb-4">
                        <i class="ph-fill ph-newspaper text-3xl"></i>
                    </div>
                    <p class="text-neutral-500">Belum ada berita yang diterbitkan saat ini.</p>
                </div>
            <?php else: ?>

                <?php foreach($latest_posts as $post): ?>
                    <?php 
                        $imagePath = 'uploads/posts/' . $post['thumbnail'];
                        $hasImage = !empty($post['thumbnail']) && file_exists($imagePath);
                        $imageUrl = $hasImage ? base_url($imagePath) : base_url('assets/img/default-news.jpg'); 
                        
                        $dateObj = strtotime($post['published_at']);
                        $dateDay = date('d', $dateObj);
                        $dateMonth = date('M', $dateObj);
                    ?>

                    <article class="relative bg-white rounded-2xl overflow-hidden border border-neutral-100 shadow-[0_10px_30px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_40px_rgba(0,0,0,0.1)] transition-all duration-300 group flex flex-col h-full transform hover:-translate-y-2">
                        
                        <a href="<?= base_url('berita/' . $post['slug']) ?>" class="absolute inset-0 z-10" aria-label="Baca selengkapnya tentang <?= esc($post['title']) ?>"></a>

                        <div class="relative h-60 overflow-hidden shrink-0">
                            <div class="absolute inset-0 bg-neutral-200 group-hover:scale-110 transition-transform duration-700">
                                <?php if($hasImage): ?>
                                    <img src="<?= $imageUrl ?>" alt="<?= esc($post['title']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full bg-neutral-100 flex items-center justify-center text-neutral-300">
                                        <i class="ph-fill ph-image text-5xl"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-lg text-center shadow-md border border-neutral-100">
                                <span class="block text-lg font-bold text-primary leading-none"><?= $dateDay ?></span>
                                <span class="block text-[10px] text-neutral-500 uppercase font-bold"><?= $dateMonth ?></span>
                            </div>
                            
                            <span class="absolute bottom-4 left-4 bg-secondary text-primary-dark text-[10px] font-bold px-3 py-1 rounded-md uppercase tracking-wide shadow-sm">
                                <?= esc($post['category']) ?>
                            </span>
                        </div>

                        <div class="p-8 flex flex-col flex-grow">
                            <h3 class="font-serif text-xl font-bold text-neutral-800 mb-3 leading-snug group-hover:text-primary transition-colors line-clamp-2">
                                <?= esc($post['title']) ?>
                            </h3>
                            
                            <div class="text-neutral-500 text-sm mb-6 line-clamp-3 leading-relaxed font-light flex-grow">
                                <?= !empty($post['meta_description']) ? esc($post['meta_description']) : strip_tags(substr($post['content'], 0, 150)) . '...' ?>
                            </div>
                            
                            <a href="<?= base_url('berita/' . $post['slug']) ?>" class="relative z-20 w-fit inline-flex items-center gap-2 text-primary text-sm font-bold hover:text-secondary hover:gap-3 transition-all mt-auto">
                                Baca Selengkapnya <i class="ph-bold ph-arrow-right"></i>
                            </a>
                        </div>
                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>
        
        <div class="text-center mt-16">
            <a href="<?= base_url('berita') ?>" class="inline-block px-8 py-3.5 rounded-full border border-primary text-primary font-bold text-sm hover:bg-primary hover:text-white transition-all shadow-sm">
                LIHAT SEMUA BERITA
            </a>
        </div>
    </div>
</section>