<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\SesiAbsensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiAbsensiController extends Controller
{
    private function authorizeKelas(Kelas $kelas)
    {
        abort_unless($kelas->dosen_id === Auth::user()->dosen->id, 403);
    }

    public function index(Kelas $kela)
    {
        $this->authorizeKelas($kela);
        $sesis = $kela->sesiAbsensis()->orderByDesc('pertemuan_ke')->get();
        $sesis->each->syncPesertaKelas();

        return view('dosen.sesi.index', ['kelasItem' => $kela, 'sesis' => $sesis]);
    }

    public function store(Request $request, Kelas $kela)
    {
        $this->authorizeKelas($kela);

        $data = $request->validate([
            'pertemuan_ke' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);
        $data['kelas_id'] = $kela->id;

        $sesi = SesiAbsensi::create($data);
        $sesi->syncPesertaKelas();

        return redirect()->route('dosen.sesi.index', $kela->id)->with('success', 'Sesi absensi berhasil dibuat.');
    }

    public function toggle(Kelas $kela, SesiAbsensi $sesi)
    {
        $this->authorizeKelas($kela);
        $sesi->update(['status_buka' => !$sesi->status_buka]);

        return back()->with('success', 'Status sesi berhasil diubah.');
    }

    public function destroy(Kelas $kela, SesiAbsensi $sesi)
    {
        $this->authorizeKelas($kela);
        $sesi->delete();

        return back()->with('success', 'Sesi absensi berhasil dihapus.');
    }
}
