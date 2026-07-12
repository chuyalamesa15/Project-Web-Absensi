<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $kelasList = $mahasiswa->kelas()->with('mataKuliah', 'dosen')->get();

        $rekap = $mahasiswa->absensis()
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('mahasiswa.dashboard', compact('kelasList', 'rekap'));
    }
}
