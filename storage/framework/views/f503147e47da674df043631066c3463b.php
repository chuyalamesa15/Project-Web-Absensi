<?php $__env->startSection('page-title', 'Rekap Laporan Absensi'); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row items-end gap-4">
        <div class="flex-1 w-full">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Kelas</label>
            <select name="kelas_id" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                <option value="">-- Pilih Kelas --</option>
                <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k->id); ?>" <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>><?php echo e($k->nama_kelas); ?> - <?php echo e($k->mataKuliah->nama_mk); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <button type="submit" class="bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">Tampilkan</button>
        <?php if(request('kelas_id')): ?>
        <a href="<?php echo e(route('admin.laporan.export', ['kelas_id' => request('kelas_id')])); ?>" class="bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">Export CSV</a>
        <?php endif; ?>
    </form>
</div>

<?php if(request('kelas_id')): ?>
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-slate-500 bg-slate-50">
                <th class="px-5 py-3 font-medium">NIM</th>
                <th class="px-5 py-3 font-medium">Nama</th>
                <th class="px-5 py-3 font-medium">Pertemuan</th>
                <th class="px-5 py-3 font-medium">Tanggal</th>
                <th class="px-5 py-3 font-medium">Status</th>
                <th class="px-5 py-3 font-medium">Keterangan</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $absensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-5 py-3 font-mono"><?php echo e($a->mahasiswa->nim); ?></td>
                    <td class="px-5 py-3"><?php echo e($a->mahasiswa->nama); ?></td>
                    <td class="px-5 py-3"><?php echo e($a->sesiAbsensi->pertemuan_ke); ?></td>
                    <td class="px-5 py-3"><?php echo e(\Carbon\Carbon::parse($a->sesiAbsensi->tanggal)->format('d M Y')); ?></td>
                    <td class="px-5 py-3">
                        <?php $badge = ['hadir'=>'bg-emerald-50 text-emerald-600','sakit'=>'bg-amber-50 text-amber-600','izin'=>'bg-indigo-50 text-indigo-600','alpa'=>'bg-red-50 text-red-600']; ?>
                        <span class="text-xs px-2 py-1 rounded-full <?php echo e($badge[$a->status]); ?>"><?php echo e(strtoupper($a->status)); ?></span>
                    </td>
                    <td class="px-5 py-3 text-slate-500"><?php echo e($a->keterangan ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada data absensi untuk kelas ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\absensi-mahasiswa\resources\views/admin/laporan/index.blade.php ENDPATH**/ ?>