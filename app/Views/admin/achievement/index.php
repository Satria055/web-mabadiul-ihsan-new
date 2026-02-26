<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-neutral-800">Manajemen Prestasi</h2>
    <a href="<?= base_url('admin/achievement/new') ?>" class="px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Tambah Prestasi
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-neutral-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-500 font-bold">
            <tr>
                <th class="p-4">Foto & Badge</th>
                <th class="p-4">Nama Kompetisi</th>
                <th class="p-4">Tanggal</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100 text-sm">
            <?php foreach ($achievements as $item): ?>
            <tr class="hover:bg-neutral-50 transition-colors">
                <td class="p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg bg-neutral-100 overflow-hidden border border-neutral-200">
                            <?php if($item['image']): ?>
                                <img src="<?= base_url('uploads/achievements/'.$item['image']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-neutral-400"><i class="ph-fill ph-trophy"></i></div>
                            <?php endif; ?>
                        </div>
                        <span class="px-2 py-1 rounded bg-secondary/10 text-secondary-dark text-[10px] font-bold uppercase border border-secondary/20">
                            <?= esc($item['rank_badge']) ?>
                        </span>
                    </div>
                </td>
                <td class="p-4 font-bold text-neutral-700"><?= esc($item['title']) ?></td>
                <td class="p-4 text-neutral-500"><?= date('d M Y', strtotime($item['event_date'])) ?></td>
                <td class="p-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="<?= base_url('admin/achievement/edit/'.$item['id']) ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="ph-bold ph-pencil-simple"></i></a>
                        <form action="<?= base_url('admin/achievement/delete/'.$item['id']) ?>" method="post" onsubmit="return confirm('Hapus data ini?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg"><i class="ph-bold ph-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>