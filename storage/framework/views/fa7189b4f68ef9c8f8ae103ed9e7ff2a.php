<?php $__env->startSection('page-title', 'Data Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100">
        <form method="GET" class="flex-1 max-w-sm">
            <div class="relative">
                <svg class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari NIM / nama..."
                    class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
            </div>
        </form>
        <a href="<?php echo e(route('admin.mahasiswa.create')); ?>"
           class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Mahasiswa
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500 bg-slate-50">
                    <th class="px-5 py-3 font-medium">NIM</th>
                    <th class="px-5 py-3 font-medium">Nama</th>
                    <th class="px-5 py-3 font-medium">Prodi</th>
                    <th class="px-5 py-3 font-medium">Angkatan</th>
                    <th class="px-5 py-3 font-medium">JK</th>
                    <th class="px-5 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $mahasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-5 py-3 font-mono font-medium text-slate-700"><?php echo e($m->nim); ?></td>
                    <td class="px-5 py-3"><?php echo e($m->nama); ?></td>
                    <td class="px-5 py-3 text-slate-500"><?php echo e($m->prodi); ?></td>
                    <td class="px-5 py-3 text-slate-500"><?php echo e($m->angkatan); ?></td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full <?php echo e($m->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-600' : 'bg-pink-50 text-pink-600'); ?>">
                            <?php echo e($m->jenis_kelamin); ?>

                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="<?php echo e(route('admin.mahasiswa.edit', $m)); ?>" class="text-brand-600 hover:text-brand-800 text-xs font-semibold">Edit</a>
                            <form method="POST" action="<?php echo e(route('admin.mahasiswa.destroy', $m)); ?>" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-red-500 hover:text-red-700 text-xs font-semibold">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada data mahasiswa.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="p-5 border-t border-slate-100">
        <?php echo e($mahasiswas->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\absensi-mahasiswa\resources\views/admin/mahasiswa/index.blade.php ENDPATH**/ ?>