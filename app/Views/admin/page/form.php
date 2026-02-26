<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#editor',
    height: 700,
    plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    branding: false,
    promotion: false,
    images_upload_url: '<?= base_url('admin/post/upload_image') ?>',
    automatic_uploads: true,
    file_picker_types: 'image',
    file_picker_callback: function (cb, value, meta) {
        var input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.onchange = function () {
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function () {
                var id = 'blobid' + (new Date()).getTime();
                var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                var base64 = reader.result.split(',')[1];
                var blobInfo = blobCache.create(id, file, base64);
                blobCache.add(blobInfo);
                cb(blobInfo.blobUri(), { title: file.name });
            };
            reader.readAsDataURL(file);
        };
        input.click();
    }
  });
</script>

<form action="<?= base_url('admin/page/update/' . $page['id']) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/page') ?>" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow hover:bg-neutral-50 transition-colors">
                <i class="ph-bold ph-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-neutral-800">Edit Halaman</h2>
                <p class="text-sm text-neutral-500">Profil Yayasan</p>
            </div>
        </div>
        <div class="hidden md:block">
            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold border border-yellow-200">
                Mode Edit: <?= esc($page['title']) ?>
            </span>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8 items-start"> 
        <div class="lg:w-3/4 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Judul Halaman</label>
                <input type="text" name="title" value="<?= old('title', $page['title']) ?>" 
                    class="w-full text-2xl font-bold border-none focus:ring-0 placeholder-neutral-300 outline-none p-0 text-neutral-800" 
                    placeholder="Judul Halaman..." required>
                
                <div class="mt-4 flex items-center gap-2 text-sm bg-neutral-50 p-3 rounded-lg border border-neutral-100">
                    <span class="text-neutral-500 font-medium">Permalink:</span>
                    <span class="text-primary font-mono text-xs"><?= base_url('profil/') ?></span>
                    <input type="text" value="<?= esc($page['slug']) ?>" readonly 
                        class="bg-transparent border-none p-0 text-neutral-600 font-bold text-sm focus:ring-0 w-full cursor-not-allowed" 
                        title="Slug terkunci">
                    <i class="ph-fill ph-lock-key text-neutral-400"></i>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-neutral-200 overflow-hidden">
                <textarea id="editor" name="content"><?= old('content', $page['content']) ?></textarea>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-2 border-b pb-2 flex items-center gap-2">
                    <i class="ph-bold ph-google-logo text-blue-500"></i> Pengaturan SEO
                </h3>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-1 mt-4">Meta Description</label>
                <textarea name="meta_description" rows="2" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:ring-2 focus:ring-primary/20 outline-none text-sm placeholder-neutral-400"><?= old('meta_description', $page['meta_description']) ?></textarea>
                <p class="text-xs text-neutral-400 mt-1">Muncul di hasil pencarian Google di bawah judul halaman.</p>
            </div>
        </div>

        <div class="lg:w-1/4 sticky top-6 space-y-6"> 
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 flex items-center gap-2">
                    <i class="ph-bold ph-floppy-disk"></i> Aksi
                </h3>
                
                <div class="space-y-4">
                    <div class="bg-neutral-50 p-3 rounded-lg border border-neutral-100">
                        <div class="flex items-center gap-2 mb-1">
                            <i class="ph-fill ph-clock text-neutral-400"></i>
                            <span class="text-xs font-bold text-neutral-500">Terakhir Diperbarui</span>
                        </div>
                        <div class="text-sm font-bold text-neutral-700">
                            <?= date('d M Y', strtotime($page['updated_at'])) ?>
                        </div>
                        <div class="text-xs text-neutral-400">
                            Pukul <?= date('H:i', strtotime($page['updated_at'])) ?> WIB
                        </div>
                    </div>

                    <div class="bg-neutral-50 p-3 rounded-lg border border-neutral-100">
                         <div class="flex items-center gap-2 mb-1">
                            <i class="ph-fill ph-link text-neutral-400"></i>
                            <span class="text-xs font-bold text-neutral-500">Status Link</span>
                        </div>
                        <a href="<?= base_url('profil/' . $page['slug']) ?>" target="_blank" class="text-xs text-primary font-bold hover:underline flex items-center gap-1">
                            Lihat Halaman <i class="ph-bold ph-arrow-square-out"></i>
                        </a>
                    </div>

                    <hr class="border-neutral-100">

                    <div class="flex flex-col gap-3">
                        <button type="submit" class="w-full px-6 py-3 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark hover:-translate-y-1 transition-all flex justify-center items-center gap-2">
                            <i class="ph-bold ph-check-circle"></i> SIMPAN
                        </button>
                        <a href="<?= base_url('admin/page') ?>" class="w-full px-6 py-3 rounded-xl border border-neutral-200 text-neutral-600 font-bold hover:bg-neutral-50 text-center text-sm">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100">
                <h4 class="font-bold text-blue-800 text-sm mb-2"><i class="ph-fill ph-info"></i> Tips Editor</h4>
                <ul class="text-xs text-blue-700 space-y-2 list-disc pl-4">
                    <li>Gunakan <strong>Heading 2</strong> untuk sub-judul.</li>
                    <li>Slug (Permalink) dikunci demi keamanan link menu.</li>
                </ul>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>