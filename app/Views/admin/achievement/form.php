<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<?php 
    // Tentukan URL Action (Create atau Update)
    $actionUrl = empty($achievement) ? base_url('admin/achievement/create') : base_url('admin/achievement/update/' . $achievement['id']);
    $isEdit = !empty($achievement);
?>

<form action="<?= $actionUrl ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/achievement') ?>" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow hover:bg-neutral-50 transition-colors">
                <i class="ph-bold ph-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-neutral-800"><?= $title ?></h2>
                <p class="text-sm text-neutral-500"><?= $isEdit ? 'Edit data: ' . esc($achievement['title']) : 'Silahkan isi detail prestasi di bawah ini' ?></p>
            </div>
        </div>
        <button type="submit" class="px-6 py-2 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark transition-all flex items-center gap-2">
            <i class="ph-bold ph-floppy-disk"></i> Simpan Data
        </button>
    </div>

    <?php if ($validation->getErrors()): ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm flex items-start gap-2">
            <i class="ph-fill ph-warning-circle mt-0.5"></i>
            <div><?= $validation->listErrors() ?></div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <div class="space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2 flex items-center gap-2">
                    <i class="ph-fill ph-info text-primary"></i> Detail Kompetisi
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Nama Kompetisi / Juara</label>
                        <input type="text" name="title" value="<?= old('title', $achievement['title'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Contoh: Juara 1 Olimpiade Matematika" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Badge / Peringkat (Singkat)</label>
                        <input type="text" name="rank_badge" value="<?= old('rank_badge', $achievement['rank_badge'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Contoh: Gold Medal / Juara Umum" required>
                        <p class="text-[10px] text-neutral-400 mt-1">Akan muncul sebagai label di atas foto.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Tanggal Perolehan</label>
                        <input type="date" name="event_date" value="<?= old('event_date', $achievement['event_date'] ?? date('Y-m-d')) ?>" class="w-full px-3 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all" required>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2 flex items-center gap-2">
                    <i class="ph-fill ph-image text-primary"></i> Dokumentasi
                </h3>
                
                <div>
                    <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Foto Penyerahan / Piala</label>
                    
                    <div class="mb-3 h-48 rounded-lg border border-neutral-200 bg-neutral-50 overflow-hidden relative group">
                        
                        <img id="previewImg" 
                             src="<?= ($isEdit && !empty($achievement['image'])) ? base_url('uploads/achievements/' . $achievement['image']) : '#' ?>" 
                             class="w-full h-full object-cover <?= ($isEdit && !empty($achievement['image'])) ? '' : 'hidden' ?>">
                        
                        <div id="previewPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-neutral-300 <?= ($isEdit && !empty($achievement['image'])) ? 'hidden' : '' ?>">
                            <i class="ph-fill ph-image text-4xl mb-2"></i>
                            <span class="text-xs font-medium">Preview Foto</span>
                        </div>
                    </div>
                    
                    <input type="file" id="imageInput" name="image" accept="image/*" class="text-sm w-full file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-colors">
                    <p class="text-[10px] text-neutral-400 mt-2">Format: JPG, PNG, JPEG. Maksimal 2MB.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200 h-full flex flex-col">
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2 flex items-center gap-2">
                    <i class="ph-fill ph-article text-primary"></i> Deskripsi & Cerita
                </h3>
                
                <div class="flex-grow">
                    <textarea name="description" rows="15" class="w-full h-full px-4 py-3 rounded-lg border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all text-sm leading-relaxed" placeholder="Ceritakan detail prestasi ini... Siapa santri yang berlomba? Bagaimana jalannya kompetisi? Apa pesan dari pencapaian ini?"><?= old('description', $achievement['description'] ?? '') ?></textarea>
                </div>
                
                <p class="text-xs text-neutral-400 mt-2 text-right">
                    Tips: Deskripsi yang menarik dapat memotivasi santri lain dan wali santri.
                </p>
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
                previewImg.classList.remove('hidden'); // Tampilkan gambar
                previewPlaceholder.classList.add('hidden'); // Sembunyikan placeholder
            }
            
            reader.readAsDataURL(file);
        }
    });
</script>

<?= $this->endSection() ?>