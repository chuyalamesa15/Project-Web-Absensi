@extends('layouts.app')
@section('page-title', $mataKuliah ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah')
@section('content')
<div class="max-w-xl bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
    <form method="POST" action="{{ $mataKuliah ? route('admin.matakuliah.update', $mataKuliah) : route('admin.matakuliah.store') }}" class="space-y-5">
        @csrf
        @if($mataKuliah) @method('PUT') @endif
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Kode Mata Kuliah</label>
            <input type="text" name="kode_mk" value="{{ old('kode_mk', $mataKuliah->kode_mk ?? '') }}" required
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            @error('kode_mk') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Mata Kuliah</label>
            <input type="text" name="nama_mk" value="{{ old('nama_mk', $mataKuliah->nama_mk ?? '') }}" required
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">SKS</label>
            <input type="number" name="sks" min="1" max="6" value="{{ old('sks', $mataKuliah->sks ?? 2) }}" required
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">Simpan</button>
            <a href="{{ route('admin.matakuliah.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:bg-slate-100 transition">Batal</a>
        </div>
    </form>
</div>
@endsection
