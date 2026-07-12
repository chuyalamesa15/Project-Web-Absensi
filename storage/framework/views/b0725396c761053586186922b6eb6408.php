<?php $__env->startSection('page-title', 'Data Dosen'); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100">
        <form method="GET" class="flex-1 max-w-sm">
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama dosen..."
                class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        </form>
        <a href="<?php echo e(route('admin.dosen.create')); ?>" class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Dosen
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-slate-500 bg-slate-50">
                <th class="px-5 py-3 font-medium">NIDN</th>
                <th class="px-5 py-3 font-medium">Nama</th>
                <th class="px-5 py-3 font-medium">No. HP</th>
                <th class="px-5 py-3 font-medium text-right">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $dosens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-5 py-3 font-mono font-medium text-slate-700"><?php echo e($d->nidn); ?></td>
                    <td class="px-5 py-3"><?php echo e($d->nama); ?></td>
                    <td class="px-5 py-3 text-slate-500"><?php echo e($d->no_hp ?? '-'); ?></td>
                    <td class="px-5 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="<?php echo e(route('admin.dosen.edit', $d)); ?>" class="text-brand-600 hover:text-brand-800 text-xs font-semibold">Edit</a>
                            <form method="POST" action="<?php echo e(route('admin.dosen.destroy', $d)); ?>" onsubmit="return confirm('Hapus data dosen ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-red-500 hover:text-red-700 text-xs font-semibold">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="px-5 py-10 text-center text-slate-400">Belum ada data dosen.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-5 border-t border-slate-100"><?php echo e($dosens->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\absensi-mahasiswa\resources\views/admin/dosen/index.blade.php ENDPATH**/ ?>