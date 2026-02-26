<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Profil">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm animate-fade-in-down">
            <i class="ph-fill ph-book-open-text"></i> Profil Yayasan
        </div>
        
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md animate-fade-in-up">
            <?= esc($page['title']) ?>
        </h1>
        
        <div class="mt-6 flex justify-center animate-fade-in-up delay-100">
            <div class="h-1 w-20 bg-secondary rounded-full"></div>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <div class="flex flex-col lg:flex-row gap-12">
        
        <aside class="lg:w-1/4">
            <div class="bg-white rounded-2xl shadow-sm border border-neutral-200 overflow-hidden sticky top-24">
                <div class="bg-primary p-4 text-white">
                    <h3 class="font-bold font-serif text-lg">Menu Profil</h3>
                </div>
                <div class="p-2">
                    <nav class="flex flex-col gap-1">
                        <?php foreach($menu_pages as $menu): ?>
                            <a href="<?= base_url('profil/' . $menu['slug']) ?>" 
                               class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all group <?= ($menu['slug'] == $page['slug']) ? 'bg-neutral-100 text-primary font-bold border-l-4 border-primary' : 'text-neutral-600 hover:bg-neutral-50 hover:text-primary' ?>">
                                <span><?= esc($menu['title']) ?></span>
                                <?php if($menu['slug'] == $page['slug']): ?>
                                    <i class="ph-bold ph-caret-right text-primary"></i>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>
        </aside>

        <article class="lg:w-3/4">
            <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-neutral-100 min-h-[400px]">
                <div class="prose prose-lg max-w-none prose-headings:font-serif prose-headings:text-primary prose-a:text-secondary prose-img:rounded-xl">
                    <?= $page['content'] ?>
                </div>

                <div class="mt-12 pt-8 border-t border-neutral-100 text-sm text-neutral-400 italic flex items-center gap-2">
                    <i class="ph-fill ph-info"></i>
                    Terakhir diperbarui pada <?= date('d F Y', strtotime($page['updated_at'])) ?>
                </div>
            </div>
        </article>

    </div>
</div>

<?= $this->endSection() ?>