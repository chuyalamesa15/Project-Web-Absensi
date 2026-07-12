# Sistem Informasi Absensi Mahasiswa (Laravel + Laragon)

## Isi Paket
- `docs/Dokumen_Perencanaan_Absensi_Mahasiswa.docx` — dokumen perencanaan proyek
- `sql/absensi_mahasiswa.sql` — skema database mentah (opsional, alternatif dari migration)
- `app/`, `database/`, `routes/`, `resources/views/`, `bootstrap/app.php` — source code Laravel siap pakai
- `.env.example`, `composer.json` — konfigurasi project

## Cara Instalasi di Laragon

1. **Buat project Laravel kosong** di folder www Laragon (lihat panduan sebelumnya):
   ```powershell
   cd C:\laragon\www
   composer create-project laravel/laravel absensi-mahasiswa
   ```

2. **Timpa (copy-paste) file-file dari paket ini** ke dalam folder `absensi-mahasiswa` yang baru dibuat, ikuti struktur folder yang sama:
   - Folder `app/Models`, `app/Http/Controllers`, `app/Http/Middleware` → timpa ke folder yang sama di project
   - Folder `database/migrations`, `database/seeders` → timpa (hapus dulu migration bawaan Laravel yang lama)
   - Folder `resources/views` → timpa seluruhnya
   - File `routes/web.php` → timpa
   - File `bootstrap/app.php` → timpa

3. **Buat database** melalui HeidiSQL/phpMyAdmin Laragon dengan nama `absensi_mahasiswa`
   (atau langsung import `sql/absensi_mahasiswa.sql` jika ingin skema manual tanpa migration).

4. **Konfigurasi .env** — copy `.env.example` menjadi `.env` di root project, sesuaikan bila perlu.

5. **Install dependency & jalankan migrasi:**
   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan project:**
   - Via Laragon Auto Virtual Host: buka `http://absensi-mahasiswa.test`
   - Atau manual: `php artisan serve` lalu buka `http://127.0.0.1:8000`

## Akun Demo (hasil seeder)

| Role      | Email                          | Password |
|-----------|---------------------------------|----------|
| Admin     | admin@kampus.ac.id             | password |
| Dosen     | budisantoso@kampus.ac.id       | password |
| Mahasiswa | andiwijaya@kampus.ac.id        | password |

## Catatan Teknis
- UI dibangun dengan **Tailwind CSS (CDN)** + **Alpine.js** untuk interaktivitas (sidebar responsif, modal, alert auto-dismiss) — tidak perlu build step npm.
- Grafik dashboard memakai **Chart.js (CDN)**.
- Middleware `role` pada `bootstrap/app.php` membatasi akses per-halaman sesuai role (admin/dosen/mahasiswa).
- Fitur export laporan tersedia dalam format CSV (bisa dibuka langsung di Excel).
- Mahasiswa dapat mengajukan status Sakit/Izin beserta bukti file selama sesi absensi masih berstatus "Terbuka".
