<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Absensi Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: {
                display: ['"Fraunces"', 'serif'], sans: ['Inter', 'sans-serif'], mono: ['"JetBrains Mono"', 'monospace'],
            },
            colors: {
                brand: {
                    50:'#FCF1F3', 100:'#F7E1E6', 200:'#EDC3CD', 300:'#DB8FA0', 400:'#C85570',
                    500:'#B02D4C', 600:'#96223E', 700:'#7A1930', 800:'#5C1224', 900:'#3D0C18', 950:'#26070F'
                },
                teal: { 50:'#FDFAEF', 100:'#F8F0D6', 200:'#F0E1AC', 300:'#E7CD7E', 400:'#DBB94D', 500:'#C9A227', 600:'#A8841C' }
            }
        } } }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1,h2 { font-family:'Fraunces', serif; }
        .paper-texture {
            background-image: radial-gradient(circle, rgba(201,162,39,0.35) 1px, transparent 1px);
            background-size: 22px 22px;
        }
    </style>
</head>
<body class="min-h-screen bg-brand-950 flex items-center justify-center p-4 relative overflow-hidden">

    <div class="absolute inset-0 paper-texture opacity-30"></div>
    <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-brand-700/40 blur-3xl"></div>
    <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-teal-500/20 blur-3xl"></div>

    <div class="relative w-full max-w-4xl grid lg:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden ring-1 ring-teal-500/20">
        <!-- Panel kiri -->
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
                <p class="mt-4 text-brand-200 text-sm leading-relaxed max-w-xs">Kelola kehadiran perkuliahan secara digital — akurat, transparan, dan mudah diakses oleh Admin, Dosen, maupun Mahasiswa.</p>
            </div>
            <div class="relative space-y-3 text-sm text-brand-200">
                <div class="flex items-center gap-2.5"><span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span> Rekap kehadiran real-time</div>
                <div class="flex items-center gap-2.5"><span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span> Multi-role: Admin, Dosen, Mahasiswa</div>
                <div class="flex items-center gap-2.5"><span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span> Export laporan akademik</div>
            </div>
        </div>

        <!-- Form login -->
        <div class="p-8 sm:p-12 flex flex-col justify-center">
            <p class="text-teal-600 text-xs font-semibold uppercase tracking-[0.2em] mb-2">Selamat Datang</p>
            <h1 class="text-2xl font-bold text-slate-800">Masuk ke Akun Anda</h1>
            <p class="text-slate-500 text-sm mt-1 mb-8">Silakan masuk untuk melanjutkan.</p>

            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition"
                        placeholder="[email protected]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition"
                        placeholder="••••••••">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-500">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Ingat saya
                </label>
                <button type="submit"
                    class="w-full bg-brand-700 hover:bg-brand-800 text-white font-semibold py-2.5 rounded-xl transition shadow-lg shadow-brand-700/30">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="<?php echo e(route('register')); ?>" class="font-semibold text-brand-700 hover:text-brand-900">Daftar sebagai Mahasiswa</a>
            </p>

            <div class="mt-8 pt-6 border-t border-slate-100 text-xs text-slate-400 space-y-1 font-mono">
                <p class="font-semibold text-slate-500 font-sans">Akun demo:</p>
                <p>Admin: <?php echo e('admin' . '@' . 'kampus.ac.id'); ?> / password</p>
                <p>Dosen: <?php echo e('budisantoso' . '@' . 'kampus.ac.id'); ?> / password</p>
                <p>Mahasiswa: <?php echo e('andiwijaya' . '@' . 'kampus.ac.id'); ?> / password</p>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\absensi-mahasiswa\resources\views/auth/login.blade.php ENDPATH**/ ?>