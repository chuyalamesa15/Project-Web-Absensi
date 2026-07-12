@extends('layouts.app')
@section('page-title', $dosen ? 'Edit Dosen' : 'Tambah Dosen')
@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
    <form method="POST" action="{{ $dosen ? route('admin.dosen.update', $dosen) : route('admin.dosen.store') }}" class="space-y-5">
        @csrf
        @if($dosen) @method('PUT') @endif
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">NIDN</label>
                <input type="text" name="nidn" value="{{ old('nidn', $dosen->nidn ?? '') }}" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                @error('nidn') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $dosen->nama ?? '') }}" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
        </div>
        @unless($dosen)
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Email (untuk login)</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>
        @endunless
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Password {{ $dosen ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input type="password" name="password" {{ $dosen ? '' : 'required' }}
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">No. HP (opsional)</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $dosen->no_hp ?? '') }}"
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">Simpan</button>
            <a href="{{ route('admin.dosen.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:bg-slate-100 transition">Batal</a>
        </div>
    </form>
</div>
@endsection
