<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<?php 
    // Tentukan URL Action (Create atau Update)
    $actionUrl = empty($partner) ? base_url('admin/partner/create') : base_url('admin/partner/update/' . $partner['id']);
    $isEdit = !empty($partner);
?>

<form action="<?= $actionUrl ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/partner') ?>" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow hover:bg-neutral-50 transition-colors">
                <i class="ph-bold ph-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-neutral-800"><?= $title ?></h2>
                <p class="text-sm text-neutral-500"><?= $isEdit ? 'Edit Mitra: ' . esc($partner['name']) : 'Tambahkan partner atau instansi baru' ?></p>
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
                    <i class="ph-fill ph-image text-primary"></i> Logo Mitra
                </h3>
                
                <div>
                    <div class="mb-3 h-48 rounded-lg border-2 border-dashed border-neutral-300 bg-neutral-50 overflow-hidden relative group flex items-center justify-center">
                        <img id="previewImg" 
                             src="<?= ($isEdit && !empty($partner['logo'])) ? base_url('uploads/partners/' . $partner['logo']) : '#' ?>" 
                             class="max-w-full max-h-full object-contain p-4 <?= ($isEdit && !empty($partner['logo'])) ? '' : 'hidden' ?>">
                        
                        <div id="previewPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-neutral-300 <?= ($isEdit && !empty($partner['logo'])) ? 'hidden' : '' ?>">
                            <i class="ph-fill ph-upload-simple text-4xl mb-2"></i>
                            <span class="text-xs font-medium">Upload Logo</span>
                        </div>
                    </div>
                    
                    <input type="file" id="imageInput" name="logo" accept="image/*" class="text-sm w-full file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-colors">
                    <p class="text-[10px] text-neutral-400 mt-2">Format: PNG/JPG. Background transparan lebih baik.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2 flex items-center gap-2">
                    <i class="ph-fill ph-info text-primary"></i> Informasi Instansi
                </h3>

                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Nama Mitra / Instansi</label>
                        <input type="text" name="name" value="<?= old('name', $partner['name'] ?? '') ?>" class="w-full px-4 py-3 rounded-lg border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Contoh: Kementerian Agama RI" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Link Website / Media Sosial (Opsional)</label>
                        <div class="flex items-center border border-neutral-300 rounded-lg overflow-hidden focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-all">
                            <span class="px-4 py-3 bg-neutral-50 text-neutral-500 border-r"><i class="ph-bold ph-link"></i></span>
                            <input type="url" name="url" value="<?= old('url', $partner['url'] ?? '') ?>" class="w-full px-4 py-3 outline-none" placeholder="https://www.kemenag.go.id">
                        </div>
                        <p class="text-[10px] text-neutral-400 mt-1">Pengunjung akan diarahkan ke link ini saat mengklik kartu mitra.</p>
                    </div>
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