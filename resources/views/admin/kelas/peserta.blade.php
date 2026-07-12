@extends('layouts.app')
@section('page-title', 'Peserta Kelas: ' . $kelasItem->nama_kelas)
@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sm:p-8">
    <p class="text-sm text-slate-500 mb-5">Pilih mahasiswa yang terdaftar di kelas <strong>{{ $kelasItem->nama_kelas }}</strong> ({{ $kelasItem->mataKuliah->nama_mk }}).</p>
    <form method="POST" action="{{ route('admin.kelas.peserta.simpan', $kelasItem) }}" class="space-y-4">
        @csrf
        <div class="max-h-96 overflow-y-auto divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @foreach($mahasiswas as $m)
            <label class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 cursor-pointer">
                <input type="checkbox" name="mahasiswa_ids[]" value="{{ $m->id }}"
                    {{ $terdaftar->contains($m->id) ? 'checked' : '' }}
                    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                <span class="text-sm text-slate-700">{{ $m->nim }} - {{ $m->nama }}</span>
            </label>
            @endforeach
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">Simpan Peserta</button>
            <a href="{{ route('admin.kelas.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:bg-slate-100 transition">Kembali</a>
        </div>
    </form>
</div>
@endsection
