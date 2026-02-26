<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Prestasi">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm animate-fade-in-down">
            <i class="ph-fill ph-trophy"></i> Prestasi Santri
        </div>
        
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md animate-fade-in-up">
            Hall of <span class="text-secondary">Fame</span>
        </h1>
        
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed animate-fade-in-up delay-100">
            Jejak langkah santri dalam mengukir prestasi, mengharumkan nama almamater di kancah regional dan nasional.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <?php if(empty($achievements)): ?>
        <div class="text-center py-20 bg-neutral-50 rounded-2xl border border-dashed border-neutral-200">
            <i class="ph-fill ph-trophy text-4xl text-neutral-300 mb-4"></i>
            <p class="text-neutral-500">Belum ada data prestasi yang ditampilkan.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($achievements as $item): ?>
                <div class="bg-white rounded-2xl border border-neutral-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden group">
                    <div class="relative h-56 overflow-hidden">
                        <?php if($item['image']): ?>
                            <img src="<?= base_url('uploads/achievements/'.$item['image']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <?php else: ?>
                            <div class="w-full h-full bg-neutral-200 flex items-center justify-center group-hover:scale-110 transition-transform duration-700">
                                <i class="ph-fill ph-trophy text-6xl text-neutral-300"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        
                        <div class="absolute top-4 left-4 bg-secondary text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-md">
                            <?= esc($item['rank_badge']) ?>
                        </div>

                        <div class="absolute bottom-4 left-4 flex items-center gap-2 text-white/90 text-xs font-medium">
                            <i class="ph-fill ph-calendar text-secondary"></i>
                            <?= date('d M Y', strtotime($item['event_date'])) ?>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="font-serif text-lg font-bold text-neutral-800 mb-3 leading-snug group-hover:text-primary transition-colors">
                            <?= esc($item['title']) ?>
                        </h3>
                        <p class="text-sm text-neutral-500 line-clamp-3 leading-relaxed">
                            <?= esc($item['description']) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>