<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<?php 
    $isEdit = !empty($unit); 
    $actionUrl = $isEdit ? base_url('admin/unit/update/' . $unit['id']) : base_url('admin/unit/create');
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  const tinymceConfig = {
    height: 400,
    plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    branding: false, promotion: false,
    images_upload_url: '<?= base_url('admin/post/upload_image') ?>',
    automatic_uploads: true, file_picker_types: 'image',
    file_picker_callback: function (cb, value, meta) { /* ... */ }
  };
  
  tinymce.init({...tinymceConfig, selector: '#descEditor'});
  tinymce.init({...tinymceConfig, selector: '#facilityEditor'});
</script>

<form action="<?= $actionUrl ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/unit') ?>" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow hover:bg-neutral-50">
                <i class="ph-bold ph-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-neutral-800"><?= $isEdit ? 'Edit Unit' : 'Tambah Unit Baru' ?></h2>
                <p class="text-sm text-neutral-500"><?= $isEdit ? esc($unit['name']) : 'Silahkan isi form di bawah ini' ?></p>
            </div>
        </div>
        <button type="submit" class="px-6 py-2 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark transition-all flex items-center gap-2">
            <i class="ph-bold ph-floppy-disk"></i> Simpan
        </button>
    </div>

    <?php if ($validation->getErrors()): ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2">Identitas Unit</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Nama Unit</label>
                        <input type="text" name="name" value="<?= old('name', $unit['name'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none" required placeholder="Contoh: SMP Unggulan">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Tipe Pendidikan</label>
                        <select name="type" class="w-full px-3 py-2 rounded-lg border border-neutral-300 bg-white">
                            <option value="formal" <?= old('type', $unit['type'] ?? '') == 'formal' ? 'selected' : '' ?>>Formal (Sekolah)</option>
                            <option value="non-formal" <?= old('type', $unit['type'] ?? '') == 'non-formal' ? 'selected' : '' ?>>Non-Formal (Pesantren)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Nama Kepala Sekolah / Mudir</label>
                        <input type="text" name="headmaster_name" value="<?= old('headmaster_name', $unit['headmaster_name'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Link Portal SIAKAD <span class="text-[10px] text-neutral-400 normal-case">(Opsional)</span></label>
                        <input type="text" name="link_siakad" value="<?= old('link_siakad', $unit['link_siakad'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none text-sm text-blue-600" placeholder="https://siakad.domain.com">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2">Media & Gambar</h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Logo Unit</label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-lg border border-neutral-200 p-1 flex items-center justify-center bg-neutral-50">
                                <?php if($isEdit && $unit['logo'] != 'default-logo.png'): ?>
                                    <img src="<?= base_url('uploads/units/' . $unit['logo']) ?>" class="w-full h-full object-contain">
                                <?php else: ?>
                                    <i class="ph-fill ph-image text-2xl text-neutral-300"></i>
                                <?php endif; ?>
                            </div>
                            <input type="file" name="logo" class="text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Foto Kepala Sekolah</label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-full border border-neutral-200 flex items-center justify-center bg-neutral-50 overflow-hidden">
                                <?php if($isEdit && $unit['headmaster_photo'] != 'default-head.jpg'): ?>
                                    <img src="<?= base_url('uploads/units/' . $unit['headmaster_photo']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <i class="ph-fill ph-user text-2xl text-neutral-300"></i>
                                <?php endif; ?>
                            </div>
                            <input type="file" name="headmaster_photo" class="text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Banner Utama (Hero)</label>
                        <div class="mb-2 h-24 rounded-lg border border-neutral-200 bg-neutral-50 overflow-hidden relative">
                            <?php if($isEdit && $unit['hero_image'] != 'default-hero.jpg'): ?>
                                <img src="<?= base_url('uploads/units/' . $unit['hero_image']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="absolute inset-0 flex items-center justify-center text-neutral-300">
                                    <span class="text-xs">Preview Banner</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <input type="file" name="hero_image" class="text-sm w-full file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                        <p class="text-[10px] text-neutral-400 mt-1">Disarankan ukuran 1200x600px</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <label class="block text-lg font-bold text-neutral-800 mb-4">Profil & Deskripsi Unit</label>
                <textarea id="descEditor" name="description"><?= old('description', $unit['description'] ?? '') ?></textarea>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <label class="block text-lg font-bold text-neutral-800 mb-4">Fasilitas & Keunggulan</label>
                <textarea id="facilityEditor" name="facilities"><?= old('facilities', $unit['facilities'] ?? '') ?></textarea>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-2 text-sm uppercase">SEO Meta Description</h3>
                <textarea name="meta_description" rows="2" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:ring-2 focus:ring-primary/20 outline-none text-sm" placeholder="Deskripsi singkat untuk Google..."><?= old('meta_description', $unit['meta_description'] ?? '') ?></textarea>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>