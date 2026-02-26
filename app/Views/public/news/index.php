<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Berita">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm animate-fade-in-down">
            <i class="ph-fill ph-newspaper-clipping"></i> Berita & Informasi Terkini
        </div>

        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md animate-fade-in-up">
            <?= isset($category_name) ? 'Kategori: <span class="text-secondary">' . esc($category_name) . '</span>' : 'Arsip Berita & <span class="text-secondary">Artikel</span>' ?>
        </h1>
        
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed animate-fade-in-up delay-100">
            Ikuti perkembangan informasi terkini, kegiatan santri, kajian kitab, dan artikel islami inspiratif dari lingkungan Mabadi'ul Ihsan.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <div class="flex flex-col lg:flex-row gap-12">
        
        <div class="lg:w-2/3">
            
            <?php if(empty($posts)): ?>
                <div class="text-center py-16 bg-neutral-50 rounded-3xl border border-dashed border-neutral-200">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white text-neutral-300 mb-4 shadow-sm">
                        <i class="ph-fill ph-newspaper text-4xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-800">Belum ada berita</h3>
                    <p class="text-neutral-500 mt-2 text-sm">Belum ada artikel yang diterbitkan dalam kategori ini.</p>
                    <a href="<?= base_url('berita') ?>" class="inline-block mt-6 px-6 py-2.5 bg-primary text-white rounded-full text-sm font-bold shadow hover:bg-primary-dark transition-all transform hover:-translate-y-1">
                        Lihat Semua Berita
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php foreach($posts as $post): ?>
                        <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-neutral-100 group flex flex-col h-full">
                            
                            <div class="relative h-56 overflow-hidden shrink-0">
                                <a href="<?= base_url('berita/' . $post['slug']) ?>" class="block h-full w-full">
                                    <div class="absolute inset-0 bg-neutral-200 group-hover:scale-110 transition-transform duration-700">
                                        <?php if(!empty($post['thumbnail']) && file_exists('uploads/posts/' . $post['thumbnail'])): ?>
                                            <img src="<?= base_url('uploads/posts/' . $post['thumbnail']) ?>" alt="<?= esc($post['title']) ?>" class="w-full h-full object-cover object-center">
                                        <?php else: ?>
                                            <div class="w-full h-full bg-primary/5 flex items-center justify-center text-primary/20"><i class="ph-fill ph-image text-5xl"></i></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-60"></div>
                                </a>
                                
                                <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-md px-3 py-1.5 rounded-lg text-center shadow-md border border-neutral-100/50">
                                    <span class="block text-lg font-bold text-primary leading-none"><?= date('d', strtotime($post['published_at'])) ?></span>
                                    <span class="block text-[10px] text-neutral-500 uppercase font-bold"><?= date('M', strtotime($post['published_at'])) ?></span>
                                </div>
                            </div>

                            <div class="p-6 flex flex-col flex-grow relative">
                                <div class="mb-3">
                                    <a href="<?= base_url('berita/kategori/' . url_title($post['category'], '-', true)) ?>" class="inline-block px-2.5 py-1 bg-secondary/10 text-secondary text-[10px] font-bold uppercase tracking-wider rounded hover:bg-secondary hover:text-white transition-colors">
                                        <?= esc($post['category']) ?>
                                    </a>
                                </div>

                                <h3 class="font-serif text-xl font-bold text-neutral-800 mb-3 leading-snug group-hover:text-primary transition-colors line-clamp-2">
                                    <a href="<?= base_url('berita/' . $post['slug']) ?>"><?= esc($post['title']) ?></a>
                                </h3>

                                <div class="text-neutral-500 text-sm mb-6 line-clamp-3 font-light leading-relaxed flex-grow">
                                    <?= !empty($post['meta_description']) ? esc($post['meta_description']) : strip_tags(substr($post['content'], 0, 120)) . '...' ?>
                                </div>

                                <a href="<?= base_url('berita/' . $post['slug']) ?>" class="inline-flex items-center gap-2 text-primary text-sm font-bold mt-auto group/link">
                                    Baca Selengkapnya <i class="ph-bold ph-arrow-right group-hover/link:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="mt-16 flex justify-center">
                    <div class="bg-white p-2 rounded-xl shadow-sm border border-neutral-100">
                        <?= $pager->links('posts', 'default_full') ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <aside class="lg:w-1/3 space-y-8 h-fit lg:sticky lg:top-24">
            
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-neutral-200 relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-secondary/5 rounded-full blur-2xl"></div>

                <h3 class="font-serif font-bold text-lg text-neutral-800 mb-6 flex items-center gap-2 relative z-10">
                    <i class="ph-bold ph-magnifying-glass text-secondary"></i> Cari Berita
                </h3>
                <form action="<?= base_url('berita') ?>" method="get" class="relative group z-10">
                    <input type="text" name="keyword" placeholder="Ketik kata kunci..." class="w-full pl-5 pr-12 py-3.5 rounded-xl border border-neutral-200 bg-neutral-50 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/10 outline-none text-sm transition-all shadow-inner">
                    <button type="submit" class="absolute right-3 top-3 p-1.5 text-neutral-400 hover:text-primary transition-colors"><i class="ph-bold ph-arrow-right text-lg"></i></button>
                </form>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-serif font-bold text-lg text-neutral-800 mb-6 flex items-center gap-2 pb-4 border-b border-neutral-100">
                    <i class="ph-bold ph-tag text-secondary"></i> Kategori
                </h3>
                <ul class="space-y-2">
                    <?php foreach($categories as $cat): ?>
                        <li>
                            <a href="<?= base_url('berita/kategori/' . $cat['slug']) ?>" class="flex justify-between items-center p-3 rounded-lg hover:bg-neutral-50 text-neutral-600 hover:text-primary transition-all group border border-transparent hover:border-neutral-100">
                                <span class="flex items-center gap-3 text-sm font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-neutral-300 group-hover:bg-primary transition-colors"></span>
                                    <?= esc($cat['name']) ?>
                                </span>
                                <i class="ph-bold ph-caret-right text-xs text-neutral-300 group-hover:text-primary transform group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-serif font-bold text-lg text-neutral-800 mb-6 flex items-center gap-2 pb-4 border-b border-neutral-100">
                    <i class="ph-bold ph-clock text-secondary"></i> Terbaru
                </h3>
                <div class="space-y-6">
                    <?php foreach($recent_posts as $recent): ?>
                        <div class="flex gap-4 group">
                            <div class="w-20 h-20 shrink-0 rounded-xl overflow-hidden bg-neutral-100 relative shadow-sm border border-neutral-100">
                                <a href="<?= base_url('berita/' . $recent['slug']) ?>" class="block h-full w-full">
                                    <?php if(!empty($recent['thumbnail']) && file_exists('uploads/posts/' . $recent['thumbnail'])): ?>
                                        <img src="<?= base_url('uploads/posts/' . $recent['thumbnail']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center text-neutral-300"><i class="ph-fill ph-image"></i></div>
                                    <?php endif; ?>
                                </a>
                            </div>
                            <div class="flex flex-col justify-center">
                                <h4 class="text-sm font-bold text-neutral-800 leading-snug mb-1.5 group-hover:text-primary transition-colors line-clamp-2">
                                    <a href="<?= base_url('berita/' . $recent['slug']) ?>"><?= esc($recent['title']) ?></a>
                                </h4>
                                <span class="text-xs text-neutral-400 flex items-center gap-1">
                                    <i class="ph-fill ph-calendar-blank text-secondary/70"></i> <?= date('d M Y', strtotime($recent['published_at'])) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </aside>

    </div>
</div>

<?= $this->endSection() ?>