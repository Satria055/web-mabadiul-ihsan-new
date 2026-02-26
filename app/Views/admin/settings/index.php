<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<div class="bg-white rounded-2xl shadow-sm border border-neutral-200 overflow-hidden" x-data="{ activeTab: 'general' }">
    
    <div class="flex border-b border-neutral-200 bg-neutral-50/50 flex-wrap">
        <button type="button" @click="activeTab = 'general'" 
            :class="activeTab === 'general' ? 'border-primary text-primary bg-white' : 'border-transparent text-neutral-500 hover:text-neutral-700 hover:bg-neutral-100'"
            class="px-4 md:px-6 py-4 text-sm font-bold border-b-2 transition-all duration-200 flex items-center gap-2">
            <i class="ph-bold ph-gear"></i> Identitas Web
        </button>
        <button type="button" @click="activeTab = 'landing'" 
            :class="activeTab === 'landing' ? 'border-primary text-primary bg-white' : 'border-transparent text-neutral-500 hover:text-neutral-700 hover:bg-neutral-100'"
            class="px-4 md:px-6 py-4 text-sm font-bold border-b-2 transition-all duration-200 flex items-center gap-2">
            <i class="ph-bold ph-monitor-play"></i> Hero Section
        </button>
        <button type="button" @click="activeTab = 'stats'" 
            :class="activeTab === 'stats' ? 'border-primary text-primary bg-white' : 'border-transparent text-neutral-500 hover:text-neutral-700 hover:bg-neutral-100'"
            class="px-4 md:px-6 py-4 text-sm font-bold border-b-2 transition-all duration-200 flex items-center gap-2">
            <i class="ph-bold ph-chart-bar"></i> Statistik Beranda
        </button>
    </div>

    <form action="<?= base_url('admin/settings/update') ?>" method="post" enctype="multipart/form-data" class="p-6 md:p-8">
        <?= csrf_field() ?>

        <div x-show="activeTab === 'general'" class="space-y-6 animate-fade-in">
            <h3 class="text-lg font-bold text-neutral-800 border-b pb-2 mb-4">Informasi Dasar</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Nama Website / Yayasan</label>
                    <input type="text" name="site_name" value="<?= esc($settings['site_name'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Email Resmi</label>
                    <input type="email" name="email" value="<?= esc($settings['email'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="<?= esc($settings['phone'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="1" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"><?= esc($settings['address'] ?? '') ?></textarea>
                </div>
            </div>

            <h3 class="text-lg font-bold text-neutral-800 border-b pb-2 pt-4 mb-4">Media Sosial & Aplikasi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1"><i class="ph-fill ph-whatsapp-logo text-green-500"></i> Link WhatsApp</label>
                    <input type="text" name="link_whatsapp" value="<?= esc($settings['link_whatsapp'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1"><i class="ph-fill ph-instagram-logo text-pink-500"></i> Link Instagram</label>
                    <input type="text" name="link_instagram" value="<?= esc($settings['link_instagram'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1"><i class="ph-fill ph-youtube-logo text-red-500"></i> Link Youtube</label>
                    <input type="text" name="link_youtube" value="<?= esc($settings['link_youtube'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1"><i class="ph-fill ph-facebook-logo text-blue-600"></i> Link Facebook</label>
                    <input type="text" name="link_facebook" value="<?= esc($settings['link_facebook'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">URL E-Learning</label>
                    <input type="text" name="url_elearning" value="<?= esc($settings['url_elearning'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">URL Siakad</label>
                    <input type="text" name="url_siakad" value="<?= esc($settings['url_siakad'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none">
                </div>
            </div>
            <h3 class="text-lg font-bold text-neutral-800 border-b pb-2 pt-4 mb-4">Logo & Tautan Penting</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-neutral-50 p-4 rounded-xl border border-neutral-200">
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Logo Website (Header, Footer, Login)</label>
                    <?php if(!empty($settings['site_logo'])): ?>
                        <div class="mb-3 bg-white p-2 rounded border border-neutral-200 inline-block">
                            <img src="<?= base_url('uploads/settings/' . $settings['site_logo']) ?>" class="h-12 object-contain">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="site_logo" accept="image/*" class="w-full text-sm text-neutral-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all">
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Link Pendaftaran (Global)</label>
                        <input type="text" name="url_registration" value="<?= esc($settings['url_registration'] ?? '') ?>" placeholder="https://forms.gle/... atau /pendaftaran" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Link Download Brosur</label>
                        <input type="text" name="url_brochure" value="<?= esc($settings['url_brochure'] ?? '') ?>" placeholder="https://drive.google.com/..." class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none focus:border-primary">
                    </div>
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'landing'" class="space-y-6 animate-fade-in" style="display: none;">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 mb-4">
                <p class="text-sm text-blue-800"><i class="ph-fill ph-info"></i> Mengatur bagian banner utama dan ajakan (CTA) di halaman beranda.</p>
            </div>
            <h3 class="text-lg font-bold text-neutral-800 border-b pb-2 mb-4">Hero Section (Video & Judul)</h3>
            <div>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Judul Utama (Besar)</label>
                <input type="text" name="hero_title" value="<?= esc($landing['hero_title'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none font-serif">
            </div>
            <div>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Sub-Judul (Deskripsi Pendek)</label>
                <textarea name="hero_subtitle" rows="2" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none"><?= esc($landing['hero_subtitle'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">URL Video Background</label>
                <input type="text" name="hero_video_url" value="<?= esc($landing['hero_video_url'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none" placeholder="assets/videos/hero.mp4">
            </div>

            <h3 class="text-lg font-bold text-neutral-800 border-b pb-2 pt-4 mb-4">Call To Action (Bagian Bawah)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Judul CTA</label>
                    <input type="text" name="cta_title" value="<?= esc($landing['cta_title'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none">
                </div>
                 <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Sub-Judul CTA</label>
                    <input type="text" name="cta_subtitle" value="<?= esc($landing['cta_subtitle'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 outline-none">
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'stats'" class="space-y-6 animate-fade-in" style="display: none;">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 mb-4">
                <p class="text-sm text-blue-800"><i class="ph-fill ph-chart-bar"></i> Angka yang diinputkan di sini akan tampil berjalan secara otomatis di halaman utama.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-neutral-50 p-4 rounded-xl border border-neutral-200">
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Total Peserta Didik</label>
                    <input type="number" name="stat_students" value="<?= esc($landing['stat_students'] ?? 0) ?>" class="w-full px-4 py-3 rounded-lg border border-neutral-300 outline-none font-bold text-lg text-primary text-center">
                </div>
                <div class="bg-neutral-50 p-4 rounded-xl border border-neutral-200">
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Total Guru & Staff</label>
                    <input type="number" name="stat_teachers" value="<?= esc($landing['stat_teachers'] ?? 0) ?>" class="w-full px-4 py-3 rounded-lg border border-neutral-300 outline-none font-bold text-lg text-primary text-center">
                </div>
                <div class="bg-neutral-50 p-4 rounded-xl border border-neutral-200">
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Jumlah Penghargaan</label>
                    <input type="number" name="stat_awards" value="<?= esc($landing['stat_awards'] ?? 0) ?>" class="w-full px-4 py-3 rounded-lg border border-neutral-300 outline-none font-bold text-lg text-primary text-center">
                </div>
                <div class="bg-neutral-50 p-4 rounded-xl border border-neutral-200">
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Tahun Mengabdi</label>
                    <input type="number" name="stat_years" value="<?= esc($landing['stat_years'] ?? 0) ?>" class="w-full px-4 py-3 rounded-lg border border-neutral-300 outline-none font-bold text-lg text-primary text-center">
                </div>
            </div>
        </div>

        <div class="pt-8 mt-8 border-t border-neutral-100 flex justify-end">
            <button type="submit" class="px-8 py-3 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark hover:-translate-y-1 transition-all duration-300 flex items-center gap-2">
                <i class="ph-bold ph-floppy-disk"></i> SIMPAN SEMUA PERUBAHAN
            </button>
        </div>

    </form>
</div>

<?= $this->endSection() ?>