<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Galeri">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm animate-fade-in-down">
            <i class="ph-fill ph-images"></i> Dokumentasi Kegiatan
        </div>
        
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md animate-fade-in-up">
            Galeri <span class="text-secondary">Aktivitas</span>
        </h1>
        
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed animate-fade-in-up delay-100">
            Dokumentasi kegiatan, fasilitas, pembelajaran, dan suasana sehari-hari di lingkungan Yayasan Mabadi'ul Ihsan.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-16" x-data="{ activeFilter: 'all', showModal: false, activeImage: '', activeTitle: '' }">
    
    <div class="flex flex-wrap justify-center gap-3 mb-12">
        <button @click="activeFilter = 'all'" 
                :class="activeFilter === 'all' ? 'bg-primary text-white shadow-md' : 'bg-white text-neutral-600 border border-neutral-200 hover:border-primary hover:text-primary'"
                class="px-6 py-2 rounded-full text-sm font-bold transition-all">
            Semua Foto
        </button>
        
        <?php foreach($categories as $cat): ?>
        <button @click="activeFilter = '<?= esc($cat) ?>'" 
                :class="activeFilter === '<?= esc($cat) ?>' ? 'bg-primary text-white shadow-md' : 'bg-white text-neutral-600 border border-neutral-200 hover:border-primary hover:text-primary'"
                class="px-6 py-2 rounded-full text-sm font-bold transition-all">
            <?= esc($cat) ?>
        </button>
        <?php endforeach; ?>
    </div>

    <?php if(empty($galleries)): ?>
        <div class="text-center py-20 bg-neutral-50 rounded-2xl border border-dashed border-neutral-200 text-neutral-400">
            <i class="ph-fill ph-images text-5xl mb-3 text-neutral-300"></i>
            <p>Belum ada dokumentasi yang dipublikasikan.</p>
        </div>
    <?php else: ?>
        <div class="columns-1 md:columns-2 lg:columns-3 xl:columns-4 gap-6 space-y-6">
            <?php foreach($galleries as $item): ?>
                <div x-show="activeFilter === 'all' || activeFilter === '<?= esc($item['category']) ?>'" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-90"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="break-inside-avoid relative group rounded-2xl overflow-hidden cursor-pointer shadow-sm hover:shadow-xl transition-all"
                     @click="showModal = true; activeImage = '<?= base_url('uploads/gallery/'.$item['image']) ?>'; activeTitle = '<?= esc($item['title'], 'js') ?>'">
                    
                    <img src="<?= base_url('uploads/gallery/'.$item['image']) ?>" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/90 via-primary-dark/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-6">
                        <span class="inline-block px-2 py-1 bg-secondary text-primary-dark text-[10px] font-bold uppercase rounded w-fit mb-2 shadow-sm">
                            <?= esc($item['category']) ?>
                        </span>
                        <h3 class="text-white font-serif font-bold leading-tight drop-shadow-md"><?= esc($item['title']) ?></h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div x-show="showModal" 
         class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-primary-dark/95 backdrop-blur-md" 
         x-transition.opacity
         style="display: none;"
         x-cloak>
        
        <button @click="showModal = false" class="absolute top-6 right-6 w-12 h-12 flex items-center justify-center rounded-full bg-white/10 hover:bg-secondary text-white hover:text-primary-dark transition-all shadow-lg z-50">
            <i class="ph-bold ph-x text-2xl"></i>
        </button>

        <div @click.outside="showModal = false" class="max-w-5xl w-full max-h-screen flex flex-col items-center relative">
            <img :src="activeImage" class="max-h-[85vh] w-auto rounded-xl shadow-2xl object-contain border border-white/10">
            <p class="text-white font-serif text-xl mt-6 text-center drop-shadow-md" x-text="activeTitle"></p>
        </div>
    </div>

</div>

<?= $this->endSection() ?>