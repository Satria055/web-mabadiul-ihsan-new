<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Unit Pendidikan">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm animate-fade-in-down">
            <i class="ph-fill ph-buildings"></i> Unit Pendidikan
        </div>
        
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md animate-fade-in-up">
            Lembaga <span class="text-secondary">Pendidikan</span>
        </h1>
        
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed animate-fade-in-up delay-100">
            Yayasan Mabadi'ul Ihsan menaungi berbagai lembaga pendidikan formal dan non-formal untuk mencetak generasi berakhlak dan berprestasi.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <div x-data="{ activeTab: 'all' }" class="max-w-6xl mx-auto">
        
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button @click="activeTab = 'all'" 
                    :class="activeTab === 'all' ? 'bg-neutral-800 text-white shadow-lg' : 'bg-white text-neutral-600 border border-neutral-200 hover:bg-neutral-50'"
                    class="px-6 py-3 rounded-full font-bold transition-all duration-300 flex items-center gap-2">
                <i class="ph-bold ph-squares-four"></i> Semua Unit
            </button>
            <button @click="activeTab = 'formal'" 
                    :class="activeTab === 'formal' ? 'bg-primary text-white shadow-lg shadow-primary/30' : 'bg-white text-neutral-600 border border-neutral-200 hover:bg-neutral-50'"
                    class="px-6 py-3 rounded-full font-bold transition-all duration-300 flex items-center gap-2">
                <i class="ph-bold ph-student"></i> Pendidikan Formal
            </button>
            <button @click="activeTab = 'non-formal'" 
                    :class="activeTab === 'non-formal' ? 'bg-secondary text-white shadow-lg shadow-secondary/30' : 'bg-white text-neutral-600 border border-neutral-200 hover:bg-neutral-50'"
                    class="px-6 py-3 rounded-full font-bold transition-all duration-300 flex items-center gap-2">
                <i class="ph-bold ph-mosque"></i> Non-Formal / Pesantren
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (!empty($units)): ?>
                <?php foreach($units as $item): ?>
                    <div x-show="activeTab === 'all' || activeTab === '<?= esc($item['type']) ?>'" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         style="display: none;">
                         
                        <?= view('public/unit/_card_unit', ['unit' => $item]) ?>
                        
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full py-16 text-center flex flex-col items-center justify-center">
                    <i class="ph-fill ph-folder-open text-6xl text-neutral-200 mb-4"></i>
                    <p class="text-neutral-500 font-medium">Belum ada data unit pendidikan yang dipublikasikan.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?= $this->endSection() ?>