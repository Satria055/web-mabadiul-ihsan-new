<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-neutral-800">Galeri Foto</h2>
    <p class="text-sm text-neutral-500">Upload dokumentasi kegiatan, fasilitas, dan lingkungan.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200 sticky top-24">
        <h3 class="font-bold text-neutral-800 mb-4 pb-2 border-b flex items-center gap-2">
            <i class="ph-fill ph-upload-simple text-primary"></i> Upload Foto Baru
        </h3>

        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-4">
                <?= implode('<br>', session()->getFlashdata('errors')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/gallery/create') ?>" method="post" enctype="multipart/form-data" class="space-y-4">
            <?= csrf_field() ?>
            
            <div>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Judul / Caption</label>
                <input type="text" name="title" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none" placeholder="Kegiatan Haflah..." required>
            </div>

            <div>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Kategori</label>
                <select name="category" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:border-primary outline-none bg-white">
                    <option value="Kegiatan">Kegiatan Santri</option>
                    <option value="Fasilitas">Fasilitas & Gedung</option>
                    <option value="Prestasi">Prestasi</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">File Foto</label>
                <input type="file" name="image" accept="image/*" class="block w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20" required>
            </div>

            <button type="submit" class="w-full py-3 bg-primary text-white font-bold rounded-xl hover:bg-primary-dark transition-all shadow-lg">
                Upload Sekarang
            </button>
        </form>
    </div>

    <div class="lg:col-span-2">
        <?php if(empty($galleries)): ?>
            <div class="text-center py-12 bg-white rounded-2xl border border-dashed border-neutral-300">
                <i class="ph-fill ph-images text-4xl text-neutral-300 mb-2"></i>
                <p class="text-neutral-500">Belum ada foto di galeri.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <?php foreach($galleries as $item): 
                    // PERBAIKAN: Proteksi file_exists dengan FCPATH
                    $imageName = $item['image'] ?? '';
                    $hasImage = (!empty($imageName) && file_exists(FCPATH . 'uploads/gallery/' . $imageName));
                ?>
                <div class="group relative bg-neutral-100 rounded-xl overflow-hidden shadow-sm border border-neutral-200 aspect-square flex items-center justify-center">
                    
                    <?php if($hasImage): ?>
                        <img src="<?= base_url('uploads/gallery/' . $imageName) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <?php else: ?>
                        <i class="ph-fill ph-image-broken text-4xl text-neutral-300"></i>
                    <?php endif; ?>
                    
                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-between p-3">
                        <div class="flex justify-end">
                            <form action="<?= base_url('admin/gallery/delete/' . $item['id']) ?>" method="post" onsubmit="return confirm('Hapus foto ini?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="bg-red-500 text-white p-1.5 rounded-lg hover:bg-red-600 transition-colors">
                                    <i class="ph-bold ph-trash"></i>
                                </button>
                            </form>
                        </div>
                        <div class="text-white">
                            <span class="text-[10px] bg-secondary text-primary-dark px-2 py-0.5 rounded font-bold uppercase"><?= esc($item['category']) ?></span>
                            <p class="text-xs font-bold mt-1 line-clamp-2"><?= esc($item['title']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<?= $this->endSection() ?>