<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-neutral-800">Halaman Profil Yayasan</h2>
    <p class="text-neutral-500 text-sm">Kelola konten halaman statis seperti Visi Misi, Sejarah, dll.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach($pages as $page): ?>
    <div class="bg-white rounded-xl shadow-sm border border-neutral-200 p-6 hover:shadow-md transition-shadow flex flex-col h-full">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-2xl">
                <i class="ph-bold ph-files"></i>
            </div>
            <div>
                <h3 class="font-bold text-neutral-800 text-lg"><?= esc($page['title']) ?></h3>
                <span class="text-xs text-neutral-400 bg-neutral-100 px-2 py-1 rounded">/profil/<?= esc($page['slug']) ?></span>
            </div>
        </div>
        
        <p class="text-neutral-500 text-sm mb-6 line-clamp-2 flex-grow">
            <?= strip_tags($page['content']) ?>
        </p>

        <div class="flex justify-between items-center pt-4 border-t border-neutral-100 mt-auto">
            <span class="text-xs text-neutral-400">Update: <?= date('d M Y', strtotime($page['updated_at'])) ?></span>
            <a href="<?= base_url('admin/page/edit/' . $page['id']) ?>" class="px-4 py-2 bg-secondary text-neutral-900 font-bold rounded-lg text-sm hover:bg-secondary-light transition-colors">
                Edit Konten
            </a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>