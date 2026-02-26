<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<?php 
    $actionUrl = empty($admission) ? base_url('admin/admission/create') : base_url('admin/admission/update/' . $admission['id']);
    $isEdit = !empty($admission);
    
    // Daftar Icon Pilihan
    $icons = [
        'ph-fill ph-number-one' => 'Angka 1',
        'ph-fill ph-number-two' => 'Angka 2',
        'ph-fill ph-number-three' => 'Angka 3',
        'ph-fill ph-number-four' => 'Angka 4',
        'ph-fill ph-files' => 'Dokumen / Formulir',
        'ph-fill ph-user-plus' => 'Daftar Akun',
        'ph-fill ph-whatsapp-logo' => 'Whatsapp / Chat',
        'ph-fill ph-exam' => 'Ujian / Tes',
        'ph-fill ph-money' => 'Pembayaran',
        'ph-fill ph-check-circle' => 'Selesai / Verifikasi',
        'ph-fill ph-graduation-cap' => 'Diterima'
    ];
?>

<form action="<?= $actionUrl ?>" method="post">
    <?= csrf_field() ?>
    
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/admission') ?>" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow hover:bg-neutral-50 transition-colors">
                <i class="ph-bold ph-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-neutral-800"><?= $title ?></h2>
                <p class="text-sm text-neutral-500"><?= $isEdit ? 'Edit Langkah' : 'Tambah langkah baru' ?></p>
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
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2">Pengaturan Langkah</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Nomor Urut</label>
                        <input type="number" name="step_number" value="<?= old('step_number', $admission['step_number'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none" placeholder="1" required>
                    </div>

                    <div x-data="{ selectedIcon: '<?= old('icon', $admission['icon'] ?? 'ph-fill ph-files') ?>' }">
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Pilih Icon</label>
                        
                        <div class="flex items-center gap-3 mb-3 p-3 bg-neutral-50 rounded-lg border border-neutral-200">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-2xl text-secondary">
                                <i :class="selectedIcon"></i>
                            </div>
                            <span class="text-sm font-medium text-neutral-600">Icon Terpilih</span>
                        </div>

                        <select name="icon" x-model="selectedIcon" class="w-full px-4 py-2 rounded-lg border border-neutral-300 bg-white focus:border-primary outline-none">
                            <?php foreach($icons as $class => $label): ?>
                                <option value="<?= $class ?>" <?= (old('icon', $admission['icon'] ?? '') == $class) ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 border-b pb-2">Konten Langkah</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Judul Langkah</label>
                        <input type="text" name="title" value="<?= old('title', $admission['title'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none" placeholder="Contoh: Isi Formulir Online" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Deskripsi Singkat</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none" placeholder="Jelaskan apa yang harus dilakukan calon santri pada tahap ini..."><?= old('description', $admission['description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

    </div>
</form>
<?= $this->endSection() ?>