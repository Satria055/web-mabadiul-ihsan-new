<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background SIAKAD">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm">
            <i class="ph-fill ph-student"></i> Portal Akademik
        </div>
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md">
            Sistem Informasi <span class="text-secondary">Akademik</span>
        </h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed">
            Pilih unit lembaga pendidikan di bawah ini untuk masuk ke dalam portal Sistem Informasi Akademik (SIAKAD) masing-masing.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 -mt-10 relative z-20 mb-24">
    <?php if(empty($siakad_units)): ?>
        <div class="bg-white rounded-3xl p-12 text-center shadow-xl border border-neutral-100 max-w-2xl mx-auto">
            <div class="w-24 h-24 bg-neutral-50 rounded-full flex items-center justify-center mx-auto mb-6 text-neutral-300">
                <i class="ph-fill ph-monitor-slash text-5xl"></i>
            </div>
            <h3 class="font-bold text-2xl text-neutral-800 mb-2">Portal Belum Tersedia</h3>
            <p class="text-neutral-500">Saat ini belum ada tautan Sistem Akademik yang ditambahkan oleh Administrator.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($siakad_units as $unit): 
                // Fallback ikon jika kosong
                $icon = !empty($unit['icon']) ? $unit['icon'] : 'ph-buildings';
            ?>
            
            <div class="group bg-white rounded-[2rem] p-8 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] hover:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.15)] border border-neutral-100 hover:border-secondary/50 transition-all duration-500 transform hover:-translate-y-2 flex flex-col h-full relative overflow-hidden">
                
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-secondary/10 to-primary/5 rounded-bl-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-700 ease-out z-0"></div>

                <div class="relative z-10 flex items-center gap-5 mb-8 border-b border-dashed border-neutral-200 pb-6">
                    <div class="w-16 h-16 shrink-0 bg-primary/5 text-primary group-hover:bg-primary group-hover:text-white rounded-2xl flex items-center justify-center transition-colors duration-500 shadow-sm">
                        <i class="ph-fill <?= esc($icon) ?> text-[2.5rem]"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold tracking-widest text-neutral-400 uppercase mb-1 block">Unit Pendidikan</span>
                        <h3 class="font-serif font-bold text-xl md:text-2xl text-neutral-800 group-hover:text-primary transition-colors duration-300 leading-tight">
                            <?= esc($unit['name']) ?>
                        </h3>
                    </div>
                </div>

                <p class="text-neutral-500 text-sm leading-relaxed mb-8 flex-grow relative z-10">
                    Masuk ke portal SIAKAD untuk mengakses nilai, jadwal pelajaran, presensi, dan informasi akademik khusus unit <?= esc($unit['name']) ?>.
                </p>

                <a href="<?= esc($unit['link_siakad']) ?>" target="_blank" class="relative z-10 w-full flex items-center justify-center gap-2 py-3.5 px-6 bg-neutral-50 group-hover:bg-secondary text-neutral-600 group-hover:text-neutral-900 font-bold rounded-xl transition-all duration-300 overflow-hidden">
                    <span class="relative z-10 flex items-center gap-2">
                        Masuk SIAKAD <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </a>
            </div>

            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>