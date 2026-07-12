<?php $__env->startSection('page-title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Total Mahasiswa</p>
            <div class="h-10 w-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-bold font-display text-slate-800 mt-3"><?php echo e($totalMahasiswa); ?></p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Total Dosen</p>
            <div class="h-10 w-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0121 15c0 3.867-3.582 7-8 7s-8-3.133-8-7a12.083 12.083 0 012.84-4.422L12 14z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-bold font-display text-slate-800 mt-3"><?php echo e($totalDosen); ?></p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Total Kelas Aktif</p>
            <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2M5 21H3m16 0h-2M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5"/></svg>
            </div>
        </div>
        <p class="text-3xl font-bold font-display text-slate-800 mt-3"><?php echo e($totalKelas); ?></p>
    </div>
</div>

<div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <h3 class="font-display font-semibold text-slate-800 mb-4">Rekap Status Kehadiran Keseluruhan</h3>
    <div class="max-w-md mx-auto">
        <canvas id="chartAbsensi"></canvas>
    </div>
</div>

<script>
    const ctx = document.getElementById('chartAbsensi');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
            datasets: [{
                data: [
                    <?php echo e($rekapStatus['hadir'] ?? 0); ?>,
                    <?php echo e($rekapStatus['sakit'] ?? 0); ?>,
                    <?php echo e($rekapStatus['izin'] ?? 0); ?>,
                    <?php echo e($rekapStatus['alpa'] ?? 0); ?>

                ],
                backgroundColor: ['#2F8F5B', '#C9A227', '#3B7A8F', '#A32941'],
                borderWidth: 0,
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\absensi-mahasiswa\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>