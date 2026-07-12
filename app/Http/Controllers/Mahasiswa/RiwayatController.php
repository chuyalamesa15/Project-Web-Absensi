<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $riwayat = $mahasiswa->absensis()
            ->with('sesiAbsensi.kelas.mataKuliah')
            ->latest('waktu_absen')
            ->paginate(15);

        return view('mahasiswa.riwayat', compact('riwayat'));
    }
}
