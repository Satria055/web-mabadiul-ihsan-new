<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<?php 
    $isEdit = !empty($testi);
    $actionUrl = $isEdit ? base_url('admin/testimonial/update/' . $testi['id']) : base_url('admin/testimonial/create');
?>

<form action="<?= $actionUrl ?>" method="post" enctype="multipart/form-data" class="max-w-4xl">
    <?= csrf_field() ?>
    
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/testimonial') ?>" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow-sm hover:bg-neutral-50 transition-colors">
                <i class="ph-bold ph-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-neutral-800"><?= $title ?></h2>
                <p class="text-sm text-neutral-500"><?= $isEdit ? 'Perbarui data ulasan.' : 'Tambahkan ulasan baru.' ?></p>
            </div>
        </div>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark transition-all flex items-center gap-2">
            <i class="ph-bold ph-floppy-disk"></i> Simpan Testimoni
        </button>
    </div>

    <?php if ($validation->getErrors()): ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm flex items-start gap-2">
            <i class="ph-fill ph-warning-circle mt-0.5"></i>
            <div><?= $validation->listErrors() ?></div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
            <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2 text-sm uppercase">Foto Profil</h3>
            
            <div class="mb-4 aspect-square rounded-full border-4 border-neutral-100 bg-neutral-50 overflow-hidden relative group flex items-center justify-center w-3/4 mx-auto">
                <img id="previewImg" 
                     src="<?= ($isEdit && !empty($testi['avatar']) && $testi['avatar'] != 'default-avatar.png') ? base_url('uploads/testimonials/' . $testi['avatar']) : '#' ?>" 
                     class="w-full h-full object-cover <?= ($isEdit && !empty($testi['avatar']) && $testi['avatar'] != 'default-avatar.png') ? '' : 'hidden' ?>">
                
                <div id="previewPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-neutral-300 <?= ($isEdit && !empty($testi['avatar']) && $testi['avatar'] != 'default-avatar.png') ? 'hidden' : '' ?>">
                    <i class="ph-fill ph-user text-5xl mb-1"></i>
                    <span class="text-[10px] font-medium uppercase tracking-widest">Upload Foto</span>
                </div>
            </div>
            
            <input type="file" id="imageInput" name="avatar" accept="image/*" class="w-full text-xs text-neutral-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-colors">
            <p class="text-[10px] text-neutral-400 mt-2 text-center">Rasio 1:1 (Persegi). Opsional.</p>
        </div>

        <div class="md:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2 text-sm uppercase">Informasi & Ulasan</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="<?= old('name', $testi['name'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" placeholder="Misal: H. Ahmad Fauzi" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Status / Peran (Role)</label>
                        <input type="text" name="role" value="<?= old('role', $testi['role'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" placeholder="Misal: Wali Santri, Alumni 2020" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Isi Testimoni</label>
                    <textarea name="content" rows="4" class="w-full px-4 py-3 rounded-lg border border-neutral-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" placeholder="Tuliskan ulasan atau kesan pesan di sini..." required><?= old('content', $testi['content'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

    </div>
</form>

<script>
    const imageInput = document.getElementById('imageInput');
    const previewImg = document.getElementById('previewImg');
    const previewPlaceholder = document.getElementById('previewPlaceholder');

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden'); 
                previewPlaceholder.classList.add('hidden'); 
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?= $this->endSection() ?>