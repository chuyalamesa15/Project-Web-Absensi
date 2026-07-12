<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SesiAbsensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id', 'pertemuan_ke', 'tanggal', 'jam_mulai', 'jam_selesai', 'status_buka',
    ];

    protected $casts = [
        'status_buka' => 'boolean',
        'tanggal' => 'date',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * Sinkronkan baris absensi sesi ini dengan peserta kelas TERKINI.
     * Dipanggil setiap kali sesi dibuat/ditampilkan, supaya relasi
     * kelas -> peserta -> absensi selalu konsisten walau Admin
     * mengubah daftar peserta kelas setelah sesi dibuka.
     */
    public function syncPesertaKelas(): void
    {
        $peserta = $this->kelas->mahasiswas;

        foreach ($peserta as $mhs) {
            Absensi::firstOrCreate([
                'sesi_absensi_id' => $this->id,
                'mahasiswa_id' => $mhs->id,
            ], ['status' => 'alpa']);
        }

        $this->absensis()
            ->whereNotIn('mahasiswa_id', $peserta->pluck('id'))
            ->delete();
    }
}
