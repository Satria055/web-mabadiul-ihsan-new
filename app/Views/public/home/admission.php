<section class="py-24 bg-primary-dark relative overflow-hidden text-white" id="pendaftaran">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-secondary rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-primary rounded-full blur-[80px] translate-y-1/2 -translate-x-1/2"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h4 class="text-secondary font-bold tracking-widest uppercase mb-3 text-sm">Penerimaan Santri Baru</h4>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-white mb-6">Alur Pendaftaran</h2>
            <p class="text-white/70 font-light">Bergabunglah bersama kami menjadi bagian dari generasi Qur'ani yang berwawasan global. Ikuti langkah mudah berikut ini.</p>
        </div>

        <?php if(empty($home_admissions)): ?>
             <div class="text-center text-white/50 py-10">Data alur pendaftaran belum diatur.</div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach($home_admissions as $step): ?>
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-secondary rounded-xl flex items-center justify-center text-primary-dark text-3xl mb-6 shadow-[0_0_15px_rgba(212,175,55,0.4)] group-hover:scale-110 transition-transform">
                            <i class="<?= $step['icon'] ?>"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3 flex items-center gap-2">
                            <span class="text-secondary/50 text-sm">0<?= $step['step_number'] ?>.</span> <?= esc($step['title']) ?>
                        </h3>
                        <p class="text-white/60 text-sm leading-relaxed">
                            <?= esc($step['description']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php 
            // link pendaftaran global
            $linkDaftar = !empty($site['url_registration']) ? $site['url_registration'] : base_url('pendaftaran'); 
        ?>
        <div class="mt-16 text-center">
            <a href="<?= esc($linkDaftar) ?>" class="inline-flex items-center gap-3 px-8 py-4 bg-secondary text-primary-dark font-bold rounded-full shadow-[0_0_20px_rgba(212,175,55,0.3)] hover:shadow-[0_0_30px_rgba(212,175,55,0.5)] hover:-translate-y-1 transition-all">
                <span>Daftar Sekarang</span>
                <i class="ph-bold ph-arrow-right"></i>
            </a>
            <p class="mt-4 text-xs text-white/40">Pendaftaran dibuka untuk Tahun Ajaran <?= date('Y') ?>/<?= date('Y')+1 ?></p>
        </div>
    </div>
</section>