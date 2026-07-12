<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = Kelas::with('mataKuliah')->orderBy('nama_kelas')->get();

        $absensis = collect();
        if ($request->kelas_id) {
            $absensis = Absensi::with(['mahasiswa', 'sesiAbsensi'])
                ->whereHas('sesiAbsensi', fn($q) => $q->where('kelas_id', $request->kelas_id))
                ->get();
        }

        return view('admin.laporan.index', compact('kelasList', 'absensis'));
    }

    public function export(Request $request)
    {
        $kelas = Kelas::with('mataKuliah')->findOrFail($request->kelas_id);
        $absensis = Absensi::with(['mahasiswa', 'sesiAbsensi'])
            ->whereHas('sesiAbsensi', fn($q) => $q->where('kelas_id', $kelas->id))
            ->get();

        $filename = 'rekap_absensi_' . str($kelas->nama_kelas)->slug() . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($absensis) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['NIM', 'Nama', 'Pertemuan', 'Tanggal', 'Status', 'Keterangan']);
            foreach ($absensis as $a) {
                fputcsv($file, [
                    $a->mahasiswa->nim,
                    $a->mahasiswa->nama,
                    $a->sesiAbsensi->pertemuan_ke,
                    $a->sesiAbsensi->tanggal,
                    strtoupper($a->status),
                    $a->keterangan,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
