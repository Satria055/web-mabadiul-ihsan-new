<?= $this->extend('_layouts/admin_main') ?>
<?= $this->section('content') ?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-neutral-800">Program Unggulan</h2>
        <p class="text-sm text-neutral-500">Maksimal 3 program yang disarankan agar tata letak web tetap rapi.</p>
    </div>
    <a href="<?= base_url('admin/program/new') ?>" class="px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow hover:bg-primary-dark transition-all flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Tambah
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php foreach ($programs as $item): 
        $features = json_decode($item['features'], true) ?? [];
    ?>
    <div class="bg-white rounded-xl shadow-sm border border-neutral-200 p-6 flex flex-col h-full relative group">
        <div class="w-14 h-14 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-4">
            <i class="ph-fill <?= esc($item['icon']) ?> text-3xl"></i>
        </div>
        <h3 class="font-bold text-lg text-neutral-800 mb-2"><?= esc($item['title']) ?></h3>
        <p class="text-sm text-neutral-500 mb-4 flex-grow"><?= esc($item['description']) ?></p>
        
        <ul class="text-xs text-neutral-600 space-y-1 mb-4">
            <?php foreach(array_slice($features, 0, 3) as $feat): ?>
                <li class="flex items-center gap-1"><i class="ph-fill ph-check-circle text-secondary"></i> <?= esc($feat) ?></li>
            <?php endforeach; ?>
        </ul>

        <div class="flex gap-2 pt-4 border-t border-neutral-100">
            <a href="<?= base_url('admin/program/edit/'.$item['id']) ?>" class="flex-1 py-2 text-center text-blue-600 bg-blue-50 hover:bg-blue-100 font-bold rounded-lg transition-colors text-sm"><i class="ph-bold ph-pencil-simple"></i> Edit</a>
            <form action="<?= base_url('admin/program/delete/'.$item['id']) ?>" method="post" onsubmit="return confirm('Hapus program ini?');" class="flex-1">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="w-full py-2 text-center text-red-600 bg-red-50 hover:bg-red-100 font-bold rounded-lg transition-colors text-sm"><i class="ph-bold ph-trash"></i> Hapus</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>