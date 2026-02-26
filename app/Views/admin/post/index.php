<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-neutral-800">Manajemen Berita</h2>
    <a href="<?= base_url('admin/post/create') ?>" class="px-5 py-2 bg-primary text-white rounded-lg shadow hover:bg-primary-dark transition-all flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Tulis Berita
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-neutral-200 overflow-hidden">
    <div class="p-4 border-b border-neutral-100 bg-neutral-50 flex justify-end">
        <form action="" method="get" class="relative">
            <input type="text" name="keyword" value="<?= $keyword ?? '' ?>" placeholder="Cari judul..." class="pl-10 pr-4 py-2 rounded-lg border border-neutral-300 focus:outline-none focus:border-primary text-sm w-64">
            <i class="ph-bold ph-magnifying-glass absolute left-3 top-2.5 text-neutral-400"></i>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-neutral-600">
            <thead class="bg-neutral-50 text-neutral-800 uppercase font-bold text-xs border-b border-neutral-200">
                <tr>
                    <th class="px-6 py-4 w-16">No</th>
                    <th class="px-6 py-4">Thumbnail</th>
                    <th class="px-6 py-4">Judul & Kategori</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                <?php if(empty($posts)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-neutral-400">Belum ada berita yang ditulis.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($posts as $index => $post): ?>
                    <tr class="hover:bg-neutral-50 transition-colors">
                        <td class="px-6 py-4 font-medium"><?= $index + 1 ?></td>
                        <td class="px-6 py-4">
                            <img src="<?= base_url('uploads/posts/' . $post['thumbnail']) ?>" alt="Thumb" class="w-16 h-12 object-cover rounded shadow-sm border border-neutral-200">
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-neutral-800 mb-1 line-clamp-1"><?= esc($post['title']) ?></div>
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold uppercase tracking-wide border border-blue-100">
                                <?= esc($post['category']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            <?= date('d M Y', strtotime($post['created_at'])) ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="<?= base_url('admin/post/edit/' . $post['id']) ?>" class="w-8 h-8 flex items-center justify-center rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-100 transition-colors" title="Edit">
                                    <i class="ph-bold ph-pencil-simple"></i>
                                </a>
                                <a href="<?= base_url('admin/post/delete/' . $post['id']) ?>" onclick="return confirm('Yakin ingin menghapus berita ini? Data yang dihapus tidak bisa dikembalikan.')" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors" title="Hapus">
                                    <i class="ph-bold ph-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-neutral-100 bg-neutral-50 flex justify-center">
        <?= $pager->links('posts', 'default_full') ?>
    </div>
</div>

<?= $this->endSection() ?>