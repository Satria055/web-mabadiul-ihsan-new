<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative h-[60vh] min-h-[400px] w-full bg-primary-dark flex items-end pb-16 overflow-hidden">
    
    <div class="absolute inset-0 z-0">
        <?php if(!empty($post['thumbnail']) && file_exists('uploads/posts/' . $post['thumbnail'])): ?>
            <img src="<?= base_url('uploads/posts/' . $post['thumbnail']) ?>" alt="<?= esc($post['title']) ?>" class="w-full h-full object-cover">
        <?php else: ?>
            <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover">
        <?php endif; ?>
        
        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark via-primary-dark/80 to-primary-dark/30"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl animate-fade-in-up">
            <a href="<?= base_url('berita/kategori/' . url_title($post['category'], '-', true)) ?>" class="inline-block px-3 py-1 bg-secondary text-neutral-900 text-xs font-bold uppercase tracking-wider rounded mb-4 hover:bg-white transition-colors shadow-sm">
                <?= esc($post['category']) ?>
            </a>
            <h1 class="font-serif text-3xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6 drop-shadow-md">
                <?= esc($post['title']) ?>
            </h1>
            <div class="flex flex-wrap items-center gap-6 text-white/90 text-sm drop-shadow-sm">
                <span class="flex items-center gap-2"><i class="ph-fill ph-calendar-blank"></i> <?= date('d F Y', strtotime($post['published_at'])) ?></span>
                <span class="flex items-center gap-2"><i class="ph-fill ph-user"></i> Admin</span>
                <span class="flex items-center gap-2"><i class="ph-fill ph-eye"></i> <?= $post['views'] ?>x Dilihat</span>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <div class="flex flex-col lg:flex-row gap-12">
        
        <article class="lg:w-2/3">
            <div class="prose prose-lg max-w-none prose-headings:font-serif prose-headings:font-bold prose-a:text-[#4A0E1B] prose-img:rounded-xl">
                <?= $post['content'] ?>
            </div>

            <div class="mt-12 pt-8 border-t border-neutral-200">
                <h4 class="font-bold text-neutral-800 mb-4">Bagikan Artikel Ini:</h4>
                <div class="flex gap-3">
                    <a href="https://wa.me/?text=<?= urlencode(current_url()) ?>" target="_blank" class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition-colors"><i class="ph-fill ph-whatsapp-logo text-xl"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" target="_blank" class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition-colors"><i class="ph-fill ph-facebook-logo text-xl"></i></a>
                    <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>" target="_blank" class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center hover:bg-sky-600 transition-colors"><i class="ph-fill ph-twitter-logo text-xl"></i></a>
                </div>
            </div>
        </article>

        <aside class="lg:w-1/3 space-y-8">
            <div class="bg-neutral-50 p-6 rounded-2xl border border-neutral-100 sticky top-24">
                <h3 class="font-serif font-bold text-xl text-neutral-800 mb-6 border-b border-neutral-200 pb-3">Berita Terkait</h3>
                
                <div class="space-y-6">
                    <?php if(empty($related_posts)): ?>
                        <p class="text-neutral-500 text-sm">Tidak ada berita terkait lainnya.</p>
                    <?php else: ?>
                        <?php foreach($related_posts as $rel): ?>
                            <div class="group">
                                <a href="<?= base_url('berita/' . $rel['slug']) ?>" class="block overflow-hidden rounded-lg mb-3">
                                    <?php if(!empty($rel['thumbnail']) && file_exists('uploads/posts/' . $rel['thumbnail'])): ?>
                                        <img src="<?= base_url('uploads/posts/' . $rel['thumbnail']) ?>" class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-500">
                                    <?php else: ?>
                                        <div class="w-full h-40 bg-neutral-200 flex items-center justify-center"><i class="ph-fill ph-image text-3xl text-neutral-400"></i></div>
                                    <?php endif; ?>
                                </a>
                                <h4 class="font-bold text-neutral-800 leading-snug mb-1 group-hover:text-[#4A0E1B] transition-colors">
                                    <a href="<?= base_url('berita/' . $rel['slug']) ?>"><?= esc($rel['title']) ?></a>
                                </h4>
                                <span class="text-xs text-neutral-400"><?= date('d M Y', strtotime($rel['published_at'])) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="mt-8 pt-6 border-t border-neutral-200 text-center">
                    <a href="<?= base_url('berita') ?>" class="inline-block px-6 py-2 border border-[#4A0E1B] text-[#4A0E1B] font-bold rounded-full text-sm hover:bg-[#4A0E1B] hover:text-white transition-all">
                        Lihat Semua Berita
                    </a>
                </div>
            </div>
        </aside>

    </div>
</div>

<?= $this->endSection() ?>