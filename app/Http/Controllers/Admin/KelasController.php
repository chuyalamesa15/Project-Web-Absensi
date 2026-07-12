<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen'])
            ->when($request->q, fn($q) => $q->where('nama_kelas', 'like', "%{$request->q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $mataKuliahs = MataKuliah::orderBy('nama_mk')->get();
        $dosens = Dosen::orderBy('nama')->get();

        return view('admin.kelas.form', ['kelasItem' => null, 'mataKuliahs' => $mataKuliahs, 'dosens' => $dosens]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'dosen_id' => 'required|exists:dosens,id',
            'nama_kelas' => 'required|string|max:50',
            'semester' => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
            'hari' => 'required|string|max:20',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        Kelas::create($data);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela)
    {
        $mataKuliahs = MataKuliah::orderBy('nama_mk')->get();
        $dosens = Dosen::orderBy('nama')->get();

        return view('admin.kelas.form', ['kelasItem' => $kela, 'mataKuliahs' => $mataKuliahs, 'dosens' => $dosens]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $data = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'dosen_id' => 'required|exists:dosens,id',
            'nama_kelas' => 'required|string|max:50',
            'semester' => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
            'hari' => 'required|string|max:20',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $kela->update($data);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    public function peserta(Kelas $kela)
    {
        $terdaftar = $kela->mahasiswas()->pluck('mahasiswas.id');
        $mahasiswas = Mahasiswa::orderBy('nama')->get();

        return view('admin.kelas.peserta', ['kelasItem' => $kela, 'mahasiswas' => $mahasiswas, 'terdaftar' => $terdaftar]);
    }

    public function simpanPeserta(Request $request, Kelas $kela)
    {
        $kela->mahasiswas()->sync($request->input('mahasiswa_ids', []));

        return back()->with('success', 'Peserta kelas berhasil diperbarui.');
    }
}
