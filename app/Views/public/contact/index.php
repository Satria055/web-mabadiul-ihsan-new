<?= $this->extend('_layouts/public_main') ?>

<?= $this->section('content') ?>

<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-primary-dark">
    
    <div class="absolute inset-0 z-0">
        <img src="<?= base_url('assets/img/gedung-pesantren.jpg') ?>" class="w-full h-full object-cover" alt="Background Kontak">
        <div class="absolute inset-0 bg-gradient-to-b from-primary-dark/95 via-primary-dark/85 to-primary-dark"></div>
    </div>

    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-sm font-bold mb-6 shadow-sm animate-fade-in-down">
            <i class="ph-fill ph-phone-call"></i> Pusat Layanan
        </div>
        
        <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md animate-fade-in-up">
            Hubungi <span class="text-secondary">Kami</span>
        </h1>
        
        <p class="text-white/80 text-lg max-w-2xl mx-auto font-light leading-relaxed animate-fade-in-up delay-100">
            Kami siap melayani dan membantu Anda terkait informasi pendaftaran, akademik, kegiatan pesantren, dan kerjasama kemitraan.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-20">
    
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-10 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl flex items-center gap-3 shadow-sm max-w-4xl mx-auto transition-all">
            <i class="ph-fill ph-check-circle text-2xl"></i>
            <div>
                <p class="font-bold">Pesan Terkirim!</p>
                <p class="text-sm"><?= session()->getFlashdata('success') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="mb-10 bg-red-50 border border-red-200 text-red-600 px-6 py-4 rounded-xl flex items-start gap-3 shadow-sm max-w-4xl mx-auto transition-all">
            <i class="ph-fill ph-warning-circle text-2xl mt-0.5"></i>
            <div>
                <p class="font-bold mb-1">Gagal Mengirim Pesan</p>
                <ul class="list-disc list-inside text-sm">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 max-w-6xl mx-auto">
        
        <div class="space-y-10">
            <div>
                <h4 class="text-secondary font-bold tracking-widest uppercase mb-3 text-sm">Informasi Kontak</h4>
                <h2 class="font-serif text-3xl font-bold text-primary mb-6">Tetap Terhubung</h2>
                <p class="text-neutral-500 leading-relaxed">
                    Jangan ragu untuk mengunjungi kantor kami atau menghubungi melalui saluran resmi di bawah ini.
                </p>
            </div>

            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary shrink-0">
                        <i class="ph-fill ph-map-pin text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-neutral-800 text-lg">Alamat Kantor</h3>
                        <p class="text-neutral-500 mt-1 leading-relaxed">
                            <?= nl2br(esc($site['address'] ?? 'Alamat belum diatur di admin panel.')) ?>
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary shrink-0">
                        <i class="ph-fill ph-envelope text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-neutral-800 text-lg">Email Resmi</h3>
                        <p class="text-neutral-500 mt-1">
                            <?= esc($site['email'] ?? 'info@sekolah.sch.id') ?>
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary shrink-0">
                        <i class="ph-fill ph-phone text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-neutral-800 text-lg">Telepon / WhatsApp</h3>
                        <p class="text-neutral-500 mt-1">
                            <?= esc($site['phone'] ?? '-') ?>
                        </p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-neutral-800 text-lg mb-4">Media Sosial</h3>
                <div class="flex gap-4">
                    <?php if(!empty($site['link_facebook'])): ?>
                        <a href="<?= $site['link_facebook'] ?>" target="_blank" class="w-10 h-10 rounded-full bg-neutral-100 flex items-center justify-center text-neutral-600 hover:bg-[#1877F2] hover:text-white transition-colors">
                            <i class="ph-fill ph-facebook-logo text-xl"></i>
                        </a>
                    <?php endif; ?>
                    <?php if(!empty($site['link_instagram'])): ?>
                        <a href="<?= $site['link_instagram'] ?>" target="_blank" class="w-10 h-10 rounded-full bg-neutral-100 flex items-center justify-center text-neutral-600 hover:bg-[#E4405F] hover:text-white transition-colors">
                            <i class="ph-fill ph-instagram-logo text-xl"></i>
                        </a>
                    <?php endif; ?>
                    <?php if(!empty($site['link_youtube'])): ?>
                        <a href="<?= $site['link_youtube'] ?>" target="_blank" class="w-10 h-10 rounded-full bg-neutral-100 flex items-center justify-center text-neutral-600 hover:bg-[#FF0000] hover:text-white transition-colors">
                            <i class="ph-fill ph-youtube-logo text-xl"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 md:p-10 rounded-3xl shadow-xl border border-neutral-100">
            <h3 class="font-serif text-2xl font-bold text-primary mb-6">Kirim Pesan</h3>
            
            <form action="<?= base_url('kontak/send') ?>" method="post" class="space-y-5">
                <?= csrf_field() ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="<?= old('name') ?>" class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Alamat Email</label>
                        <input type="email" name="email" value="<?= old('email') ?>" class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Subjek Pesan</label>
                    <input type="text" name="subject" value="<?= old('subject') ?>" class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Isi Pesan</label>
                    <textarea name="message" rows="5" class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" required><?= old('message') ?></textarea>
                </div>

                <button type="submit" class="w-full py-4 bg-secondary text-primary-dark font-bold rounded-xl shadow-lg hover:bg-secondary-dark hover:-translate-y-1 transition-all">
                    Kirim Pesan Sekarang
                </button>
            </form>
        </div>

    </div>

    <?php if(!empty($site['google_maps_embed'])): ?>
        <div class="mt-20 rounded-2xl overflow-hidden shadow-lg border border-neutral-200 h-96">
            <?= $site['google_maps_embed'] ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>