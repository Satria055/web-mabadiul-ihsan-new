<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-neutral-800">Kotak Pesan</h2>
    <p class="text-sm text-neutral-500">Daftar pertanyaan dan pesan dari pengunjung website.</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-neutral-200 overflow-hidden" x-data="{ showModal: false, activeMsg: {} }">
    <table class="w-full text-left border-collapse">
        <thead class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-500 font-bold">
            <tr>
                <th class="p-4 w-10">Sts</th>
                <th class="p-4">Pengirim</th>
                <th class="p-4">Subjek</th>
                <th class="p-4">Tanggal</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100 text-sm">
            <?php if(empty($messages)): ?>
            <tr>
                <td colspan="5" class="p-8 text-center text-neutral-400">Belum ada pesan masuk.</td>
            </tr>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                <tr class="hover:bg-neutral-50 transition-colors <?= (isset($msg['status']) && $msg['status'] == 'unread') ? 'bg-blue-50/30' : '' ?>">
                    <td class="p-4 text-center">
                        <?php if(isset($msg['status']) && $msg['status'] == 'unread'): ?>
                            <div class="w-2.5 h-2.5 rounded-full bg-red-500 mx-auto" title="Belum Dibaca"></div>
                        <?php else: ?>
                            <div class="w-2.5 h-2.5 rounded-full bg-neutral-300 mx-auto" title="Sudah Dibaca"></div>
                        <?php endif; ?>
                    </td>
                    <td class="p-4">
                        <div class="font-bold text-neutral-800"><?= esc($msg['name'] ?? 'Anonim') ?></div>
                        <div class="text-xs text-neutral-500"><?= esc($msg['email'] ?? '-') ?></div>
                    </td>
                    <td class="p-4">
                        <span class="text-neutral-700 font-medium"><?= esc($msg['subject'] ?? 'Tanpa Subjek') ?></span>
                        <p class="text-xs text-neutral-400 mt-1 line-clamp-1"><?= esc($msg['message'] ?? '') ?></p>
                    </td>
                    <td class="p-4 text-neutral-500 whitespace-nowrap text-xs">
                        <?= date('d M Y, H:i', strtotime($msg['created_at'] ?? 'now')) ?>
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <?php 
                                $jsData = htmlspecialchars(json_encode([
                                    'id'      => $msg['id'] ?? '',
                                    'name'    => $msg['name'] ?? '',
                                    'email'   => $msg['email'] ?? '',
                                    'subject' => $msg['subject'] ?? '',
                                    'message' => $msg['message'] ?? '',
                                    'date'    => date('d M Y H:i', strtotime($msg['created_at'] ?? 'now')),
                                    'status'  => $msg['status'] ?? 'read'
                                ]), ENT_QUOTES, 'UTF-8');
                            ?>
                            
                            <button @click="activeMsg = JSON.parse('<?= $jsData ?>'); showModal = true;" 
                                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Baca Pesan">
                                <i class="ph-bold ph-eye"></i>
                            </button>
                            
                            <form action="<?= base_url('admin/message/delete/'.($msg['id'] ?? '')) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus pesan ini secara permanen?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Permanen">
                                    <i class="ph-bold ph-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div x-show="showModal" 
         class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" 
         x-transition.opacity
         style="display: none;">
        
        <div @click.outside="showModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all">
            <div class="p-6 border-b border-neutral-100 flex justify-between items-start bg-neutral-50">
                <div>
                    <h3 class="font-bold text-lg text-neutral-800" x-text="activeMsg.subject"></h3>
                    <p class="text-sm text-neutral-500 mt-1">
                        Dari: <span x-text="activeMsg.name" class="font-medium text-neutral-700"></span> 
                        (<a :href="'mailto:' + activeMsg.email" class="text-primary hover:underline" x-text="activeMsg.email"></a>)
                    </p>
                    <p class="text-xs text-neutral-400 mt-1" x-text="activeMsg.date"></p>
                </div>
                <button @click="showModal = false" class="text-neutral-400 hover:text-red-500 transition-colors">
                    <i class="ph-bold ph-x text-xl"></i>
                </button>
            </div>
            
            <div class="p-6 max-h-[60vh] overflow-y-auto">
                <p class="text-neutral-700 leading-relaxed whitespace-pre-wrap" x-text="activeMsg.message"></p>
            </div>

            <div class="p-4 border-t border-neutral-100 bg-neutral-50 flex justify-end gap-3 items-center">
                <button @click="showModal = false" class="px-4 py-2 text-neutral-600 hover:bg-neutral-200 rounded-lg text-sm font-bold transition-colors">Tutup</button>
                
                <template x-if="activeMsg.status === 'unread'">
                    <a :href="'<?= base_url('admin/message/mark_read/') ?>' + activeMsg.id" 
                       class="px-4 py-2 bg-primary text-white hover:bg-primary-dark rounded-lg text-sm font-bold transition-colors flex items-center gap-2 shadow-sm">
                        <i class="ph-bold ph-check-circle"></i> Tandai Selesai
                    </a>
                </template>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>