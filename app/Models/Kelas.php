<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $fillable = [
        'mata_kuliah_id', 'dosen_id', 'nama_kelas',
        'semester', 'tahun_ajaran', 'hari', 'jam_mulai', 'jam_selesai',
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function mahasiswas()
    {
        return $this->belongsToMany(Mahasiswa::class, 'kelas_mahasiswa');
    }

    public function sesiAbsensis()
    {
        return $this->hasMany(SesiAbsensi::class);
    }
}
