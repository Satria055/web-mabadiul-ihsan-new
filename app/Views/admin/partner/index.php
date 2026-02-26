<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-neutral-800">Manajemen Kemitraan</h2>
    <a href="<?= base_url('admin/partner/new') ?>" class="px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Tambah Mitra
    </a>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
    <?php foreach ($partners as $item): 
        // Proteksi keberadaan file fisik logo
        $logoName = $item['logo'] ?? '';
        $hasLogo = (!empty($logoName) && file_exists(FCPATH . 'uploads/partners/' . $logoName));
    ?>
    <div class="bg-white rounded-xl shadow-sm border border-neutral-200 p-4 flex flex-col items-center text-center group hover:shadow-md transition-all relative">
        
        <div class="h-24 w-full flex items-center justify-center mb-3 bg-neutral-50 rounded-lg p-2 overflow-hidden">
            <?php if($hasLogo): ?>
                <img src="<?= base_url('uploads/partners/' . $logoName) ?>" class="max-h-full max-w-full object-contain grayscale group-hover:grayscale-0 transition-all">
            <?php else: ?>
                <i class="ph-fill ph-image-broken text-3xl text-neutral-300"></i>
            <?php endif; ?>
        </div>
        
        <h3 class="font-bold text-neutral-700 text-sm mb-1"><?= esc($item['name']) ?></h3>
        
        <?php if(!empty($item['url'])): ?>
            <a href="<?= esc($item['url']) ?>" target="_blank" rel="noopener noreferrer" class="text-xs text-blue-500 hover:underline truncate w-full block">Link Website</a>
        <?php else: ?>
            <span class="text-xs text-neutral-400">-</span>
        <?php endif; ?>

        <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 rounded-lg shadow p-1">
            <a href="<?= base_url('admin/partner/edit/'.$item['id']) ?>" class="p-1 text-blue-600 hover:bg-blue-50 rounded"><i class="ph-bold ph-pencil-simple"></i></a>
            <form action="<?= base_url('admin/partner/delete/'.$item['id']) ?>" method="post" onsubmit="return confirm('Hapus mitra ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="p-1 text-red-600 hover:bg-red-50 rounded"><i class="ph-bold ph-trash"></i></button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>