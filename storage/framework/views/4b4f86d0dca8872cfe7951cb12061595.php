<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Absensi Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: {
            display: ['"Fraunces"', 'serif'], sans: ['Inter', 'sans-serif'], mono: ['"JetBrains Mono"', 'monospace']
        }, colors: {
            brand: {
                50:'#FCF1F3', 100:'#F7E1E6', 200:'#EDC3CD', 300:'#DB8FA0', 400:'#C85570',
                500:'#B02D4C', 600:'#96223E', 700:'#7A1930', 800:'#5C1224', 900:'#3D0C18', 950:'#26070F'
            },
            teal: { 50:'#FDFAEF', 100:'#F8F0D6', 200:'#F0E1AC', 300:'#E7CD7E', 400:'#DBB94D', 500:'#C9A227', 600:'#A8841C' }
        } } } }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; } h1,h2 { font-family:'Fraunces', serif; } [x-cloak] { display: none !important; }
        .paper-texture { background-image: radial-gradient(circle, rgba(201,162,39,0.35) 1px, transparent 1px); background-size: 22px 22px; }
    </style>
</head>
<body class="min-h-screen bg-brand-950 flex items-center justify-center p-4 relative overflow-hidden">

    <div class="absolute inset-0 paper-texture opacity-30"></div>
    <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-brand-700/40 blur-3xl"></div>
    <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-teal-500/20 blur-3xl"></div>

    <div class="relative w-full max-w-4xl grid lg:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden ring-1 ring-teal-500/20">
        <!-- Panel kiri (sama seperti login) -->
        <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-brand-900 to-brand-950 text-white relative">
            <div class="absolute inset-0 paper-texture opacity-20"></div>
            <div class="relative">
                <svg viewBox="0 0 40 40" class="h-14 w-14 mb-6">
                    <circle cx="20" cy="20" r="19" fill="#14100D"/>
                    <circle cx="20" cy="20" r="19" fill="none" stroke="#C9A227" stroke-width="1.2"/>
                    <circle cx="20" cy="20" r="15.5" fill="none" stroke="#C9A227" stroke-width="0.6" stroke-dasharray="1.4 2.4" opacity="0.7"/>
                    <text x="20" y="25.5" text-anchor="middle" font-family="Fraunces, serif" font-weight="700" font-size="13" fill="#E7CD7E" letter-spacing="0.5">AK</text>
                </svg>
                <p class="text-teal-400 text-xs font-semibold uppercase tracking-[0.2em] mb-2">Sistem Akademik</p>
                <h2 class="text-3xl font-bold font-display leading-snug">Absensi<br>Kampus</h2>
                <p class="mt-4 text-brand-200 text-sm leading-relaxed max-w-xs">Daftarkan akun Anda untuk mulai memantau kehadiran perkuliahan secara digital.</p>
            </div>
            <div class="relative space-y-3 text-sm text-brand-200">
                <div class="flex items-center gap-2.5"><span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span> Rekap kehadiran real-time</div>
                <div class="flex items-center gap-2.5"><span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span> Ajukan izin/sakit dengan bukti</div>
                <div class="flex items-center gap-2.5"><span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span> Pantau riwayat absensi kapan saja</div>
            </div>
        </div>

        <!-- Form register -->
        <div class="p-8 sm:p-12 flex flex-col justify-center max-h-[90vh] overflow-y-auto">
            <p class="text-teal-600 text-xs font-semibold uppercase tracking-[0.2em] mb-2">Bergabung</p>
            <h1 class="text-2xl font-bold text-slate-800">Daftar Akun Baru</h1>
            <p class="text-slate-500 text-sm mt-1 mb-8">Lengkapi data berikut untuk membuat akun.</p>

            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3">
                    <ul class="list-disc list-inside space-y-0.5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-4" x-data="{ role: '<?php echo e(old('role', 'mahasiswa')); ?>' }">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Daftar Sebagai</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="mahasiswa" x-model="role" class="hidden peer">
                            <div class="text-center rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-500 peer-checked:bg-brand-700 peer-checked:text-white peer-checked:border-brand-700 transition">
                                Mahasiswa
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="dosen" x-model="role" class="hidden peer">
                            <div class="text-center rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-500 peer-checked:bg-brand-700 peer-checked:text-white peer-checked:border-brand-700 transition">
                                Dosen
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="admin" x-model="role" class="hidden peer">
                            <div class="text-center rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-500 peer-checked:bg-brand-700 peer-checked:text-white peer-checked:border-brand-700 transition">
                                Admin
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div x-show="role === 'mahasiswa'" x-cloak>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">NIM</label>
                        <input type="text" name="nim" value="<?php echo e(old('nim')); ?>" :required="role === 'mahasiswa'"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                    </div>
                    <div x-show="role === 'dosen'" x-cloak>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">NIDN</label>
                        <input type="text" name="nidn" value="<?php echo e(old('nidn')); ?>" :required="role === 'dosen'"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="nama" value="<?php echo e(old('nama')); ?>" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition"
                        placeholder="nama@kampus.ac.id">
                </div>

                <div class="grid sm:grid-cols-3 gap-4" x-show="role === 'mahasiswa'" x-cloak>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Program Studi</label>
                        <input type="text" name="prodi" value="<?php echo e(old('prodi')); ?>" :required="role === 'mahasiswa'"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Angkatan</label>
                        <input type="number" name="angkatan" value="<?php echo e(old('angkatan', date('Y'))); ?>" :required="role === 'mahasiswa'"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                            <option value="L" <?php echo e(old('jenis_kelamin') === 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                            <option value="P" <?php echo e(old('jenis_kelamin') === 'P' ? 'selected' : ''); ?>>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                        <input type="password" name="password" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition"
                            placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-brand-700 hover:bg-brand-800 text-white font-semibold py-2.5 rounded-xl transition shadow-lg shadow-brand-700/30">
                    Daftar Sekarang
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="<?php echo e(route('login')); ?>" class="font-semibold text-brand-700 hover:text-brand-900">Masuk di sini</a>
            </p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\absensi-mahasiswa\resources\views/auth/register.blade.php ENDPATH**/ ?>