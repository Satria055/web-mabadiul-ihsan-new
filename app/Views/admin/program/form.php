<?= $this->extend('_layouts/admin_main') ?>
<?= $this->section('content') ?>

<?php 
    $isEdit = !empty($program);
    $actionUrl = $isEdit ? base_url('admin/program/update/'.$program['id']) : base_url('admin/program/create');
    $features = $isEdit ? (json_decode($program['features'], true) ?? []) : [''];
?>

<form action="<?= $actionUrl ?>" method="post" class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-neutral-200 max-w-3xl">
    <?= csrf_field() ?>
    
    <div class="flex items-center gap-3 mb-6 border-b pb-4">
        <a href="<?= base_url('admin/program') ?>" class="w-10 h-10 flex items-center justify-center rounded-full bg-neutral-100 hover:bg-neutral-200 transition-colors"><i class="ph-bold ph-arrow-left"></i></a>
        <h2 class="text-2xl font-bold text-neutral-800"><?= $title ?></h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Nama Program</label>
            <input type="text" name="title" value="<?= old('title', $program['title'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:border-primary outline-none transition-all" required>
        </div>
        <div>
            <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Kode Ikon Phosphor</label>
            <input type="text" name="icon" value="<?= old('icon', $program['icon'] ?? 'ph-star') ?>" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:border-primary outline-none transition-all" placeholder="Misal: ph-student" required>
            <a href="https://phosphoricons.com/" target="_blank" class="text-[10px] text-blue-500 hover:underline mt-1 block">Cari referensi ikon di sini</a>
        </div>
    </div>

    <div class="mb-6">
        <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Deskripsi Singkat</label>
        <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:border-primary outline-none transition-all"><?= old('description', $program['description'] ?? '') ?></textarea>
    </div>

    <div class="mb-8" x-data="{ items: <?= htmlspecialchars(json_encode(empty($features) ? [''] : $features), ENT_QUOTES, 'UTF-8') ?> }">
        <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Poin Keunggulan (List)</label>
        <template x-for="(item, index) in items" :key="index">
            <div class="flex gap-2 mb-2">
                <input type="text" x-model="items[index]" name="features[]" class="flex-1 px-4 py-2 rounded-lg border border-neutral-300 outline-none text-sm" placeholder="Tulis poin keunggulan...">
                <button type="button" @click="items.splice(index, 1)" class="w-10 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 flex items-center justify-center"><i class="ph-bold ph-trash"></i></button>
            </div>
        </template>
        <button type="button" @click="items.push('')" class="text-xs font-bold text-primary mt-2 flex items-center gap-1 hover:underline"><i class="ph-bold ph-plus-circle"></i> Tambah Poin</button>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-8 py-3 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark transition-all">Simpan Program</button>
    </div>
</form>

<?= $this->endSection() ?>