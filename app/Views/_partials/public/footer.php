<footer class="bg-neutral-900 text-white border-t border-neutral-800">
    <div class="container mx-auto px-4 pt-16 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <?php if(!empty($site['site_logo'])): ?>
                        <img src="<?= base_url('uploads/settings/' . $site['site_logo']) ?>" alt="Logo <?= esc($site['site_name'] ?? '') ?>" class="h-14 object-contain">
                    <?php else: ?>
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-secondary">
                            <i class="ph-fill ph-mosque text-2xl"></i>
                        </div>
                        <span class="font-serif font-bold text-xl text-white"><?= esc($site['site_name'] ?? "Mabadi'ul Ihsan") ?></span>
                    <?php endif; ?>
                </div>

                <p class="text-neutral-400 text-sm leading-relaxed">
                    <?= $site['description'] ?? "Yayasan Pondok Pesantren Mabadi'ul Ihsan & Daar Al Ihsan Banyuwangi. Menyatukan tradisi salaf dengan pendidikan modern." ?>
                </p>
                <div class="flex gap-4">
                    <?php if(!empty($site['link_whatsapp'])): ?>
                        <a href="<?= $site['link_whatsapp'] ?>" target="_blank" class="w-10 h-10 rounded-full bg-neutral-800 flex items-center justify-center text-neutral-400 hover:bg-primary hover:text-white transition-all"><i class="ph-fill ph-whatsapp-logo text-xl"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($site['link_instagram'])): ?>
                        <a href="<?= $site['link_instagram'] ?>" target="_blank" class="w-10 h-10 rounded-full bg-neutral-800 flex items-center justify-center text-neutral-400 hover:bg-primary hover:text-white transition-all"><i class="ph-fill ph-instagram-logo text-xl"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($site['link_facebook'])): ?>
                        <a href="<?= $site['link_facebook'] ?>" target="_blank" class="w-10 h-10 rounded-full bg-neutral-800 flex items-center justify-center text-neutral-400 hover:bg-primary hover:text-white transition-all"><i class="ph-fill ph-facebook-logo text-xl"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($site['link_youtube'])): ?>
                        <a href="<?= $site['link_youtube'] ?>" target="_blank" class="w-10 h-10 rounded-full bg-neutral-800 flex items-center justify-center text-neutral-400 hover:bg-primary hover:text-white transition-all"><i class="ph-fill ph-youtube-logo text-xl"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <h4 class="font-bold text-lg mb-6 text-secondary">Tautan Cepat</h4>
                <ul class="space-y-3 text-sm text-neutral-400">
                    <li><a href="<?= base_url('profil/tentang-kami') ?>" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-caret-right"></i> Profil Yayasan</a></li>
                    <li><a href="<?= base_url('pendidikan') ?>" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-caret-right"></i> Unit Pendidikan</a></li>
                    <li><a href="<?= base_url('berita') ?>" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-caret-right"></i> Berita & Artikel</a></li>
                    <li><a href="<?= base_url('galeri') ?>" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-caret-right"></i> Galeri Kegiatan</a></li>
                    <li><a href="<?= base_url('kontak') ?>" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-caret-right"></i> Kontak Kami</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-lg mb-6 text-secondary">Layanan Digital</h4>
                <ul class="space-y-3 text-sm text-neutral-400">
                    <li><a href="<?= esc($site['url_elearning'] ?? '#') ?>" target="_blank" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-laptop"></i> E-Learning</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-books"></i> E-Perpus</a></li>
                    <li><a href="<?= base_url('siakad') ?>" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-student"></i> Siakad (Sistem Akademik)</a></li>
                    <li><a href="https://silabor.my.id" target="_blank" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-flask"></i> I-Lab</a></li>
                    <li><a href="https://itmiha.my.id" target="_blank" class="hover:text-primary transition-colors flex items-center gap-2"><i class="ph-bold ph-users"></i> Team IT Support</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-lg mb-6 text-secondary">Hubungi Kami</h4>
                <ul class="space-y-4 text-sm text-neutral-400">
                    <li class="flex items-start gap-3">
                        <i class="ph-fill ph-map-pin text-primary text-xl mt-0.5"></i>
                        <span><?= esc($site['address'] ?? 'Alamat belum diatur') ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph-fill ph-phone text-primary text-xl"></i>
                        <span><?= esc($site['phone'] ?? '(0333) xxx-xxxx') ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph-fill ph-envelope text-primary text-xl"></i>
                        <span><?= esc($site['email'] ?? 'info@mabadiulihsan.sch.id') ?></span>
                    </li>
                    
                    <li class="pt-4 border-t border-neutral-800">
                        <?php $linkBrosur = !empty($site['url_brochure']) ? $site['url_brochure'] : '#'; ?>
                        <a href="<?= esc($linkBrosur) ?>" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 bg-white/5 hover:bg-primary hover:text-white text-neutral-300 text-sm font-bold rounded-xl transition-all border border-white/10 group">
                            <i class="ph-bold ph-download-simple group-hover:-translate-y-1 transition-transform"></i> Download Brosur
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="border-t border-neutral-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-neutral-500">
            <p>&copy; <?= date('Y') ?> <?= esc($site['site_name'] ?? "Yayasan Mabadi'ul Ihsan") ?>. All Rights Reserved.</p>
            <p>Developed by <a href="https://satrify.my.id" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline">satrify.my.id</a> | Satria Yudha Pratama, S.Kom.</p>
        </div>
    </div>
</footer>