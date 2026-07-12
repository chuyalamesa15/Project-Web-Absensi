<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $mataKuliahs = MataKuliah::when($request->q, fn($q) => $q->where('nama_mk', 'like', "%{$request->q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.matakuliah.index', compact('mataKuliahs'));
    }

    public function create()
    {
        return view('admin.matakuliah.form', ['mataKuliah' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk',
            'nama_mk' => 'required|string|max:150',
            'sks' => 'required|integer|min:1|max:6',
        ]);

        MataKuliah::create($data);

        return redirect()->route('admin.matakuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $matakuliah)
    {
        return view('admin.matakuliah.form', ['mataKuliah' => $matakuliah]);
    }

    public function update(Request $request, MataKuliah $matakuliah)
    {
        $data = $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk,' . $matakuliah->id,
            'nama_mk' => 'required|string|max:150',
            'sks' => 'required|integer|min:1|max:6',
        ]);

        $matakuliah->update($data);

        return redirect()->route('admin.matakuliah.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $matakuliah)
    {
        $matakuliah->delete();

        return back()->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
