<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IzinController extends Controller
{
    public function update(Request $request, Absensi $absensi)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_unless($absensi->mahasiswa_id === $mahasiswa->id, 403);
        abort_unless($absensi->sesiAbsensi->status_buka, 403, 'Sesi absensi sudah ditutup.');

        $data = $request->validate([
            'status' => 'required|in:sakit,izin,hadir',
            'keterangan' => 'nullable|string|max:255',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')->store('bukti-izin', 'public');
        }

        $data['waktu_absen'] = now();
        $absensi->update($data);

        return back()->with('success', 'Absensi/izin berhasil disimpan.');
    }
}
