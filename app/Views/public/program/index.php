<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Program">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm">
            <i class="ph-fill ph-book-open-text"></i> Kurikulum Kami
        </div>
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md">
            Program <span class="text-secondary">Unggulan</span>
        </h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed">
            Kami merancang kurikulum dan program pendidikan terbaik untuk mencetak generasi yang cerdas secara intelektual dan berakhlakul karimah.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-20">
    <?php if(empty($programs)): ?>
        <div class="text-center py-20 bg-neutral-50 rounded-3xl border border-dashed border-neutral-200">
            <i class="ph-fill ph-cards text-5xl text-neutral-300 mb-3"></i>
            <p class="text-neutral-500 font-medium">Belum ada data program yang dipublikasikan.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
            <?php foreach($programs as $index => $prog): 
                // Mengubah warna setiap kartu kelipatan 3 agar ada variasi desain (seperti di landing page)
                $isHighlighted = (($index + 1) % 3 == 0);
                
                // Konversi fitur dari JSON ke Array
                $features = !empty($prog['features']) ? json_decode($prog['features'], true) : [];
            ?>
            
            <div class="group <?= $isHighlighted ? 'bg-primary text-white border-secondary shadow-xl' : 'bg-white border-transparent shadow-md border-neutral-100' ?> rounded-[2rem] p-8 border-b-[6px] hover:border-secondary transition-all duration-500 transform hover:-translate-y-2 relative overflow-hidden flex flex-col h-full">
                
                <?php if($isHighlighted): ?>
                    <div class="absolute top-0 right-0 opacity-10 pointer-events-none group-hover:scale-110 group-hover:rotate-3 transition-all duration-700">
                        <i class="ph-fill ph-mosque text-[200px] -mr-16 -mt-16"></i>
                    </div>
                <?php endif; ?>

                <div class="w-16 h-16 <?= $isHighlighted ? 'bg-white/10 text-secondary backdrop-blur-sm' : 'bg-primary/5 text-primary' ?> rounded-2xl flex items-center justify-center mb-8 transition-colors duration-500 relative z-10">
                    <i class="ph-fill <?= esc($prog['icon']) ?> text-[2.5rem]"></i>
                </div>
                
                <h3 class="font-serif font-bold text-2xl <?= $isHighlighted ? 'text-white' : 'text-neutral-800' ?> mb-4 relative z-10">
                    <?= esc($prog['title']) ?>
                </h3>
                
                <p class="<?= $isHighlighted ? 'text-white/80 border-white/20' : 'text-neutral-500 border-neutral-200' ?> mb-8 text-sm leading-relaxed border-b border-dashed pb-6 relative z-10 flex-grow">
                    <?= esc($prog['description']) ?>
                </p>
                
                <ul class="space-y-4 relative z-10 mt-auto">
                    <?php if(is_array($features)): foreach($features as $feat): ?>
                        <li class="flex items-center gap-3 <?= $isHighlighted ? 'text-white/90' : 'text-neutral-700' ?> text-sm font-medium">
                            <i class="ph-fill <?= $isHighlighted ? 'ph-circle text-[10px]' : 'ph-check-circle text-lg' ?> text-secondary"></i>
                            <span><?= esc($feat) ?></span>
                        </li>
                    <?php endforeach; endif; ?>
                </ul>
            </div>
            
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>