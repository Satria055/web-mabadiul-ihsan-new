<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-neutral-800">Unit Pendidikan</h2>
        <p class="text-neutral-500 text-sm">Kelola profil sekolah formal dan non-formal.</p>
    </div>
    <a href="<?= base_url('admin/unit/new') ?>" class="px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark transition-all flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Tambah Unit Baru
    </a>
</div>

<div class="mb-8 flex items-center gap-2 overflow-x-auto pb-2">
    <a href="<?= base_url('admin/unit') ?>" 
       class="px-4 py-2 rounded-lg text-sm font-bold border transition-all whitespace-nowrap
       <?= empty($activeFilter) ? 'bg-neutral-800 text-white border-neutral-800' : 'bg-white text-neutral-600 border-neutral-200 hover:bg-neutral-50' ?>">
       Semua Unit
    </a>

    <a href="<?= base_url('admin/unit?type=formal') ?>" 
       class="px-4 py-2 rounded-lg text-sm font-bold border transition-all whitespace-nowrap flex items-center gap-2
       <?= $activeFilter == 'formal' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-neutral-600 border-neutral-200 hover:bg-blue-50 hover:text-blue-600' ?>">
       <i class="ph-fill ph-student"></i> Pendidikan Formal
    </a>

    <a href="<?= base_url('admin/unit?type=non-formal') ?>" 
       class="px-4 py-2 rounded-lg text-sm font-bold border transition-all whitespace-nowrap flex items-center gap-2
       <?= $activeFilter == 'non-formal' ? 'bg-green-600 text-white border-green-600' : 'bg-white text-neutral-600 border-neutral-200 hover:bg-green-50 hover:text-green-600' ?>">
       <i class="ph-fill ph-mosque"></i> Non-Formal / Pesantren
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    <?php if(empty($units)): ?>
        <div class="col-span-full py-12 text-center bg-white rounded-xl border border-dashed border-neutral-300">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-neutral-100 text-neutral-400 mb-4">
                <i class="ph-fill ph-folder-open text-3xl"></i>
            </div>
            <p class="text-neutral-500 font-medium">Tidak ada data unit pada kategori ini.</p>
            <a href="<?= base_url('admin/unit') ?>" class="text-primary text-sm font-bold mt-2 inline-block hover:underline">Lihat Semua Data</a>
        </div>
    <?php else: ?>
        <?php foreach($units as $unit): ?>
        <div class="bg-white rounded-xl shadow-sm border border-neutral-200 overflow-hidden hover:shadow-md transition-all group flex flex-col h-full">
            
            <div class="p-6 flex items-start justify-between bg-neutral-50/50 border-b border-neutral-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-lg bg-white border border-neutral-100 p-1 shadow-sm flex items-center justify-center overflow-hidden">
                        <?php if($unit['logo'] == 'default-logo.png'): ?>
                            <i class="ph-fill ph-buildings text-3xl text-neutral-300"></i>
                        <?php else: ?>
                            <img src="<?= base_url('uploads/units/' . $unit['logo']) ?>" class="w-full h-full object-contain">
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="font-bold text-neutral-800 text-lg leading-tight mb-1"><?= esc($unit['name']) ?></h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide border <?= $unit['type'] == 'formal' ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-green-50 text-green-600 border-green-100' ?>">
                            <?= esc($unit['type']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-4 flex-grow">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-neutral-100 overflow-hidden shrink-0 border border-neutral-200">
                        <?php if($unit['headmaster_photo'] == 'default-head.jpg'): ?>
                            <div class="w-full h-full flex items-center justify-center text-neutral-400"><i class="ph-fill ph-user"></i></div>
                        <?php else: ?>
                            <img src="<?= base_url('uploads/units/' . $unit['headmaster_photo']) ?>" class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="text-[10px] text-neutral-400 font-bold uppercase">Kepala Sekolah</p>
                        <p class="text-sm text-neutral-700 font-medium line-clamp-1"><?= esc($unit['headmaster_name']) ?></p>
                    </div>
                </div>
                
                <p class="text-sm text-neutral-500 line-clamp-3">
                    <?= strip_tags($unit['description'] ?? 'Belum ada deskripsi.') ?>
                </p>
            </div>

            <div class="px-6 py-4 bg-neutral-50 border-t border-neutral-100 flex gap-2">
                <a href="<?= base_url('admin/unit/edit/' . $unit['id']) ?>" class="flex-1 py-2 bg-white border border-neutral-200 text-neutral-600 font-bold rounded-lg text-sm hover:bg-primary hover:text-white hover:border-primary transition-colors text-center">
                    <i class="ph-bold ph-pencil-simple"></i> Edit
                </a>
                <form action="<?= base_url('admin/unit/delete/' . $unit['id']) ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit ini? Data yang dihapus tidak bisa dikembalikan.');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="py-2 px-3 bg-red-50 border border-red-100 text-red-600 font-bold rounded-lg text-sm hover:bg-red-600 hover:text-white transition-colors">
                        <i class="ph-bold ph-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>