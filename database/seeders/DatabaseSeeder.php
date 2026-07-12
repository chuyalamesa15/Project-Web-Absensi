<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $domain = 'kampus.ac.id';

        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin' . '@' . $domain,
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Dosen
        $userDosen = User::create([
            'name' => 'Dr. Budi Santoso',
            'email' => 'budisantoso' . '@' . $domain,
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);
        $dosen = Dosen::create([
            'user_id' => $userDosen->id,
            'nidn' => '0012345678',
            'nama' => 'Dr. Budi Santoso',
            'no_hp' => '081234567890',
        ]);

        // Mahasiswa (3 contoh)
        $mahasiswaData = [
            ['nim' => '2201001', 'nama' => 'Andi Wijaya', 'emailLocal' => 'andiwijaya', 'prodi' => 'Teknik Informatika', 'jk' => 'L'],
            ['nim' => '2201002', 'nama' => 'Siti Rahma', 'emailLocal' => 'sitirahma', 'prodi' => 'Teknik Informatika', 'jk' => 'P'],
            ['nim' => '2201003', 'nama' => 'Reza Pratama', 'emailLocal' => 'rezapratama', 'prodi' => 'Sistem Informasi', 'jk' => 'L'],
        ];

        $mahasiswas = [];
        foreach ($mahasiswaData as $m) {
            $u = User::create([
                'name' => $m['nama'],
                'email' => $m['emailLocal'] . '@' . $domain,
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]);
            $mahasiswas[] = Mahasiswa::create([
                'user_id' => $u->id,
                'nim' => $m['nim'],
                'nama' => $m['nama'],
                'prodi' => $m['prodi'],
                'angkatan' => 2022,
                'jenis_kelamin' => $m['jk'],
            ]);
        }

        // Mata Kuliah
        $mk = MataKuliah::create([
            'kode_mk' => 'IF101',
            'nama_mk' => 'Pemrograman Web',
            'sks' => 3,
        ]);

        // Kelas
        $kelas = Kelas::create([
            'mata_kuliah_id' => $mk->id,
            'dosen_id' => $dosen->id,
            'nama_kelas' => 'TI-3A',
            'semester' => '3',
            'tahun_ajaran' => '2025/2026',
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:30',
        ]);

        // Daftarkan mahasiswa ke kelas
        $kelas->mahasiswas()->attach(collect($mahasiswas)->pluck('id'));
    }
}
