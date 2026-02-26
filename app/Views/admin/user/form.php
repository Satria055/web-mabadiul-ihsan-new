<?= $this->extend('_layouts/admin_main') ?>

<?= $this->section('content') ?>

<?php 
    $isEdit = !empty($user);
    $actionUrl = $isEdit ? base_url('admin/user/update/' . $user['id']) : base_url('admin/user/create');
?>

<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="<?= base_url('admin/user') ?>" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow-sm border border-neutral-200 hover:bg-neutral-50 transition-colors">
            <i class="ph-bold ph-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-neutral-800"><?= $title ?></h2>
            <p class="text-sm text-neutral-500"><?= $isEdit ? 'Perbarui data akun administrator.' : 'Tambahkan akun admin baru.' ?></p>
        </div>
    </div>
</div>

<div class="max-w-3xl">
    <form action="<?= $actionUrl ?>" method="post" class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-neutral-200 space-y-6">
        <?= csrf_field() ?>
        
        <?php if ($validation->getErrors()): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm flex items-start gap-2 mb-6">
                <i class="ph-fill ph-warning-circle mt-0.5"></i>
                <ul class="list-disc list-inside">
                    <?php foreach($validation->getErrors() as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="<?= old('name', $user['name'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Misal: Ahmad Fulan" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Username</label>
                <input type="text" name="username" value="<?= old('username', $user['username'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="ahmadfulan" required>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">Alamat Email</label>
            <input type="email" name="email" value="<?= old('email', $user['email'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="ahmad@mabadiulihsan.sch.id" required>
        </div>

        <div class="pt-4 border-t border-neutral-100">
            <label class="block text-xs font-bold text-neutral-500 uppercase mb-2">
                Password Login 
                <?= $isEdit ? '<span class="text-neutral-400 font-normal normal-case ml-1">(Kosongkan jika tidak ingin mengubah sandi)</span>' : '' ?>
            </label>
            <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:border-primary outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Minimal 6 karakter" <?= $isEdit ? '' : 'required' ?>>
        </div>

        <div class="pt-4 flex justify-end">
            <button type="submit" class="px-8 py-3 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-primary-dark transition-all flex items-center gap-2">
                <i class="ph-bold ph-floppy-disk"></i> Simpan Data Pengguna
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>