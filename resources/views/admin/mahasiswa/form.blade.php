@extends('layouts.app')
@section('page-title', $mahasiswa ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
    <form method="POST" action="{{ $mahasiswa ? route('admin.mahasiswa.update', $mahasiswa) : route('admin.mahasiswa.store') }}" class="space-y-5">
        @csrf
        @if($mahasiswa) @method('PUT') @endif

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">NIM</label>
                <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim ?? '') }}" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                @error('nim') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama ?? '') }}" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
        </div>

        @unless($mahasiswa)
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Email (untuk login)</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>
        @endunless

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                Password {{ $mahasiswa ? '(kosongkan jika tidak diubah)' : '' }}
            </label>
            <input type="password" name="password" {{ $mahasiswa ? '' : 'required' }}
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        </div>

        <div class="grid sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Program Studi</label>
                <input type="text" name="prodi" value="{{ old('prodi', $mahasiswa->prodi ?? '') }}" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Angkatan</label>
                <input type="number" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan ?? date('Y')) }}" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    <option value="L" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">No. HP (opsional)</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $mahasiswa->no_hp ?? '') }}"
                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">
                Simpan
            </button>
            <a href="{{ route('admin.mahasiswa.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:bg-slate-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
