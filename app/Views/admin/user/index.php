<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-neutral-800">Manajemen Pengguna</h2>
        <p class="text-sm text-neutral-500">Kelola akun administrator website.</p>
    </div>
    <a href="<?= base_url('admin/user/new') ?>" class="px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark flex items-center gap-2 transition-all">
        <i class="ph-bold ph-user-plus"></i> Tambah User
    </a>
</div>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="mb-6 bg-red-50 text-red-700 px-4 py-3 rounded-xl border border-red-200 flex items-center gap-2">
        <i class="ph-fill ph-warning-circle text-lg"></i>
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow-sm border border-neutral-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-500 font-bold">
            <tr>
                <th class="p-4">Pengguna</th>
                <th class="p-4">Kontak / Kredensial</th>
                <th class="p-4">Login Terakhir</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100 text-sm">
            <?php foreach ($users as $u): 
                $isSuperAdmin = ($u['id'] == 1);
                $isCurrentUser = ($u['id'] == $currentUserId);
            ?>
            <tr class="hover:bg-neutral-50 transition-colors">
                <td class="p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-lg">
                            <?= strtoupper(substr($u['name'], 0, 1)) ?>
                        </div>
                        <div>
                            <div class="font-bold text-neutral-800 flex items-center gap-2">
                                <?= esc($u['name']) ?>
                                <?php if($isSuperAdmin): ?>
                                    <span class="px-2 py-0.5 bg-secondary text-primary-dark text-[10px] uppercase rounded font-bold tracking-wider shadow-sm">Super Admin</span>
                                <?php endif; ?>
                                <?php if($isCurrentUser): ?>
                                    <span class="px-2 py-0.5 bg-green-100 text-green-700 text-[10px] uppercase rounded font-bold tracking-wider">Anda</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </td>
                <td class="p-4">
                    <div class="font-medium text-neutral-700">@<?= esc($u['username']) ?></div>
                    <div class="text-xs text-neutral-500"><?= esc($u['email']) ?></div>
                </td>
                <td class="p-4 text-neutral-500 text-xs">
                    <?= !empty($u['last_login']) ? date('d M Y, H:i', strtotime($u['last_login'])) : '<span class="italic">Belum pernah login</span>' ?>
                </td>
                <td class="p-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <?php 
                            // Logika UI untuk tombol Edit
                            $canEdit = !$isSuperAdmin || ($isSuperAdmin && $isCurrentUser);
                        ?>
                        <?php if($canEdit): ?>
                            <a href="<?= base_url('admin/user/edit/' . $u['id']) ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit Pengguna">
                                <i class="ph-bold ph-pencil-simple"></i>
                            </a>
                        <?php else: ?>
                            <button disabled class="p-2 text-neutral-300 cursor-not-allowed" title="Terkunci: Milik Super Admin">
                                <i class="ph-fill ph-lock-key"></i>
                            </button>
                        <?php endif; ?>

                        <?php if(!$isSuperAdmin && !$isCurrentUser): ?>
                            <form action="<?= base_url('admin/user/delete/' . $u['id']) ?>" method="post" onsubmit="return confirm('Hapus user ini secara permanen?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Pengguna">
                                    <i class="ph-bold ph-trash"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <button disabled class="p-2 text-neutral-300 cursor-not-allowed" title="Tidak dapat dihapus">
                                <i class="ph-bold ph-trash"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>