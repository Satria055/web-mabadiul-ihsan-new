<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-neutral-800">Manajemen Testimoni</h2>
        <p class="text-sm text-neutral-500">Kelola ulasan dari wali santri, alumni, atau tokoh masyarakat.</p>
    </div>
    <a href="<?= base_url('admin/testimonial/new') ?>" class="px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark transition-all flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Tambah Testimoni
    </a>
</div>

<?php if(empty($testimonials)): ?>
    <div class="bg-white rounded-2xl border border-dashed border-neutral-300 p-12 text-center">
        <i class="ph-fill ph-quotes text-5xl text-neutral-300 mb-3"></i>
        <p class="text-neutral-500">Belum ada data testimoni yang ditambahkan.</p>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($testimonials as $item): 
            $avatarUrl = ($item['avatar'] != 'default-avatar.png' && file_exists(FCPATH . 'uploads/testimonials/' . $item['avatar'])) 
                        ? base_url('uploads/testimonials/' . $item['avatar']) 
                        : null;
        ?>
        <div class="bg-white rounded-xl shadow-sm border border-neutral-200 p-6 flex flex-col h-full relative group hover:shadow-md transition-all">
            <div class="text-secondary/20 text-5xl absolute top-4 right-4"><i class="ph-fill ph-quotes"></i></div>
            
            <p class="text-neutral-600 text-sm italic mb-6 relative z-10 flex-grow line-clamp-4">
                "<?= esc($item['content']) ?>"
            </p>
            
            <div class="flex items-center gap-4 pt-4 border-t border-neutral-100">
                <div class="w-12 h-12 rounded-full bg-neutral-100 overflow-hidden flex-shrink-0 border border-neutral-200 flex items-center justify-center">
                    <?php if($avatarUrl): ?>
                        <img src="<?= $avatarUrl ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <i class="ph-fill ph-user text-2xl text-neutral-400"></i>
                    <?php endif; ?>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-neutral-800 text-sm line-clamp-1"><?= esc($item['name']) ?></h3>
                    <p class="text-xs text-neutral-500 uppercase tracking-wide line-clamp-1"><?= esc($item['role']) ?></p>
                </div>
            </div>

            <div class="absolute top-4 right-4 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 rounded-lg shadow p-1 z-20">
                <a href="<?= base_url('admin/testimonial/edit/'.$item['id']) ?>" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded" title="Edit"><i class="ph-bold ph-pencil-simple text-lg"></i></a>
                <form action="<?= base_url('admin/testimonial/delete/'.$item['id']) ?>" method="post" onsubmit="return confirm('Hapus testimoni ini secara permanen?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded" title="Hapus"><i class="ph-bold ph-trash text-lg"></i></button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>