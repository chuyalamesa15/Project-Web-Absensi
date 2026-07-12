<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\SesiAbsensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function edit(Kelas $kela, SesiAbsensi $sesi)
    {
        abort_unless($kela->dosen_id === Auth::user()->dosen->id, 403);

        // Sinkronkan baris absensi dengan peserta kelas terkini —
        // menjaga relasi tetap konsisten walau peserta kelas
        // ditambah/diubah oleh Admin SETELAH sesi absensi dibuka.
        $sesi->syncPesertaKelas();

        $absensis = $sesi->absensis()->with('mahasiswa')->get()->sortBy('mahasiswa.nama');

        return view('dosen.absensi.edit', ['kelasItem' => $kela, 'sesi' => $sesi, 'absensis' => $absensis]);
    }

    public function update(Request $request, Kelas $kela, SesiAbsensi $sesi)
    {
        abort_unless($kela->dosen_id === Auth::user()->dosen->id, 403);

        $data = $request->validate([
            'status' => 'required|array',
            'status.*' => 'in:hadir,sakit,izin,alpa',
            'keterangan' => 'nullable|array',
        ]);

        foreach ($data['status'] as $absensiId => $status) {
            $sesi->absensis()->where('id', $absensiId)->update([
                'status' => $status,
                'keterangan' => $data['keterangan'][$absensiId] ?? null,
                'waktu_absen' => now(),
            ]);
        }

        return redirect()->route('dosen.sesi.index', $kela->id)->with('success', 'Kehadiran berhasil disimpan.');
    }
}
