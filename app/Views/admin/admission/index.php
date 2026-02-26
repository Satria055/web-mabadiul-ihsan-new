<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-neutral-800">Alur Pendaftaran</h2>
        <p class="text-sm text-neutral-500">Kelola langkah-langkah pendaftaran siswa baru.</p>
    </div>
    <a href="<?= base_url('admin/admission/new') ?>" class="px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Tambah Langkah
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-neutral-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-500 font-bold">
            <tr>
                <th class="p-4 w-16 text-center">No</th>
                <th class="p-4 w-20 text-center">Icon</th>
                <th class="p-4">Judul & Deskripsi</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100 text-sm">
            <?php foreach ($admissions as $item): ?>
            <tr class="hover:bg-neutral-50 transition-colors">
                <td class="p-4 text-center font-bold text-primary text-lg">
                    <?= $item['step_number'] ?>
                </td>
                <td class="p-4 text-center">
                    <div class="w-10 h-10 rounded-full bg-neutral-100 text-secondary flex items-center justify-center mx-auto text-xl">
                        <i class="<?= $item['icon'] ?>"></i>
                    </div>
                </td>
                <td class="p-4">
                    <h3 class="font-bold text-neutral-800"><?= esc($item['title']) ?></h3>
                    <p class="text-neutral-500 text-xs mt-1 max-w-md"><?= esc($item['description']) ?></p>
                </td>
                <td class="p-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="<?= base_url('admin/admission/edit/'.$item['id']) ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="ph-bold ph-pencil-simple"></i></a>
                        <form action="<?= base_url('admin/admission/delete/'.$item['id']) ?>" method="post" onsubmit="return confirm('Hapus langkah ini?');">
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