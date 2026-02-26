<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#editor',
    height: 600,
    plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    branding: false,
    promotion: false,

    // --- KONFIGURASI UPLOAD GAMBAR ---
    // 1. URL ke Controller yang kita buat tadi
    images_upload_url: '<?= base_url('admin/post/upload_image') ?>',
    
    // 2. Agar tidak perlu setting path manual
    relative_urls: false,
    remove_script_host: false,
    convert_urls: true,

    // 3. Mengaktifkan Tab Upload di Dialog Image
    image_title: true,
    automatic_uploads: true,
    file_picker_types: 'image',
    
    // 4. Custom File Picker (Agar tombol Browse muncul dan membuka explorer)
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

                // Panggil callback untuk menampilkan gambar di dialog
                cb(blobInfo.blobUri(), { title: file.name });
            };
            reader.readAsDataURL(file);
        };

        input.click();
    }
  });
</script>

<form action="<?= isset($post) ? base_url('admin/post/update/' . $post['id']) : base_url('admin/post/store') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="flex flex-col lg:flex-row gap-8">
        
        <div class="lg:w-2/3 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <input type="text" name="title" id="titleInput" value="<?= old('title', $post['title'] ?? '') ?>" 
                    class="w-full text-2xl font-bold border-none focus:ring-0 placeholder-neutral-300 outline-none" 
                    placeholder="Tambahkan Judul Berita Disini..." required>
                
                <div class="mt-2 flex items-center gap-2 text-sm text-neutral-500">
                    <span>Permalink:</span>
                    <input type="text" name="slug" id="slugInput" value="<?= old('slug', $post['slug'] ?? '') ?>" 
                        class="bg-neutral-50 border border-neutral-200 px-2 py-1 rounded text-xs w-full max-w-md focus:border-primary outline-none text-neutral-600">
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-neutral-200 overflow-hidden">
                <textarea id="editor" name="content"><?= old('content', $post['content'] ?? '') ?></textarea>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-2 border-b pb-2">Pengaturan SEO</h3>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Meta Description</label>
                <textarea name="meta_description" rows="2" class="w-full px-4 py-2 rounded-lg border border-neutral-300 focus:ring-2 focus:ring-primary/20 outline-none text-sm"><?= old('meta_description', $post['meta_description'] ?? '') ?></textarea>
                <p class="text-xs text-neutral-400 mt-1">Deskripsi singkat yang muncul di hasil pencarian Google.</p>
            </div>

        </div>

        <div class="lg:w-1/3 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4 flex items-center gap-2">
                    <i class="ph-bold ph-paper-plane-right"></i> Publikasi
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Status</label>
                        <select name="status" class="w-full px-4 py-2 rounded-lg border border-neutral-300 bg-white">
                            <option value="published" <?= (old('status', $post['status'] ?? '') == 'published') ? 'selected' : '' ?>>Published (Tayang)</option>
                            <option value="draft" <?= (old('status', $post['status'] ?? '') == 'draft') ? 'selected' : '' ?>>Draft (Konsep)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-neutral-500 uppercase mb-1">Tanggal Posting</label>
                        <input type="datetime-local" name="published_at" value="<?= old('published_at', isset($post['published_at']) ? date('Y-m-d\TH:i', strtotime($post['published_at'])) : date('Y-m-d\TH:i')) ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300">
                    </div>

                    <hr class="border-neutral-100">

                    <div class="flex justify-between items-center">
                        <a href="<?= base_url('admin/post') ?>" class="text-red-500 text-sm font-bold hover:underline">Batal</a>
                        <button type="submit" class="px-6 py-2 bg-primary text-white font-bold rounded-lg shadow hover:bg-primary-dark transition-all">
                            <?= isset($post) ? 'Update' : 'Publish' ?>
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200" x-data="categoryApp()">
                <h3 class="font-bold text-neutral-800 mb-4 flex items-center gap-2">
                    <i class="ph-bold ph-tag"></i> Kategori
                </h3>

                <div class="max-h-40 overflow-y-auto space-y-2 mb-4 border border-neutral-100 p-2 rounded bg-neutral-50">
                    <?php foreach($categories as $cat): ?>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="category" value="<?= $cat['name'] ?>" 
                            <?= (old('category', $post['category'] ?? '') == $cat['name']) ? 'checked' : '' ?>
                            class="text-primary focus:ring-primary border-gray-300">
                        <span class="text-sm text-neutral-700"><?= $cat['name'] ?></span>
                    </label>
                    <?php endforeach; ?>
                    
                    <template x-for="newCat in newCategories">
                         <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="category" :value="newCat" checked class="text-primary focus:ring-primary border-gray-300">
                            <span class="text-sm text-neutral-700" x-text="newCat"></span>
                        </label>
                    </template>
                </div>

                <div x-show="!showInput">
                    <button type="button" @click="showInput = true" class="text-primary text-sm font-bold flex items-center gap-1 hover:underline">
                        <i class="ph-bold ph-plus"></i> Tambah Kategori Baru
                    </button>
                </div>

                <div x-show="showInput" class="flex gap-2 mt-2">
                    <input type="text" x-model="catName" class="w-full px-2 py-1 text-sm border border-neutral-300 rounded" placeholder="Nama kategori...">
                    <button type="button" @click="addCategory" class="bg-neutral-200 px-3 py-1 rounded text-xs font-bold hover:bg-neutral-300">Add</button>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-2 text-sm uppercase tracking-wide">Tanggal Kegiatan</h3>
                <p class="text-xs text-neutral-400 mb-2">Isi jika berita ini adalah liputan kegiatan / agenda.</p>
                <input type="date" name="event_date" value="<?= old('event_date', $post['event_date'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-neutral-300">
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-neutral-200">
                <h3 class="font-bold text-neutral-800 mb-4">Gambar Unggulan</h3>
                
                <div class="border-2 border-dashed border-neutral-300 rounded-xl p-4 text-center hover:bg-neutral-50 transition-colors relative">
                    <input type="file" name="thumbnail" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(this)">
                    <div id="uploadPlaceholder">
                        <?php if(isset($post) && !empty($post['thumbnail'])): ?>
                            <img src="<?= base_url('uploads/posts/' . $post['thumbnail']) ?>" class="w-full h-auto rounded-lg shadow-sm mx-auto">
                        <?php else: ?>
                            <i class="ph-bold ph-image text-4xl text-neutral-300 mb-2"></i>
                            <p class="text-xs text-neutral-500">Klik untuk upload gambar</p>
                        <?php endif; ?>
                    </div>
                    <img id="imgPreview" class="hidden w-full h-auto rounded-lg shadow-sm mx-auto mt-2">
                </div>
            </div>

        </div>
    </div>
</form>

<script>
    // 1. Auto Slug Generator
    const titleInput = document.getElementById('titleInput');
    const slugInput = document.getElementById('slugInput');
    
    titleInput.addEventListener('keyup', function() {
        if(!<?= isset($post) ? 'true' : 'false' ?> || slugInput.value === '') {
            let title = titleInput.value.toLowerCase().trim();
            slugInput.value = title.replace(/[^a-z0-9 -]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
        }
    });

    // 2. Image Preview
    function previewImage(input) {
        const preview = document.getElementById('imgPreview');
        const placeholder = document.getElementById('uploadPlaceholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // 3. Alpine JS untuk Kategori AJAX
    function categoryApp() {
        return {
            showInput: false,
            catName: '',
            newCategories: [],
            addCategory() {
                if(this.catName.trim() === '') return;
                
                fetch('<?= base_url('admin/post/ajax_category') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    },
                    body: 'name=' + encodeURIComponent(this.catName)
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        this.newCategories.push(data.name);
                        this.catName = '';
                        this.showInput = false;
                    }
                });
            }
        }
    }
</script>

<?= $this->endSection() ?>