@extends('layouts.app')
@section('page-title', 'Dashboard Dosen')
@section('content')
<h3 class="font-display font-semibold text-slate-800 mb-4">Kelas yang Anda Ampu</h3>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($kelasList as $k)
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition">
        <p class="text-xs font-semibold text-teal-600 uppercase tracking-wide">{{ $k->mataKuliah->kode_mk }}</p>
        <h4 class="font-display font-bold text-slate-800 mt-1">{{ $k->mataKuliah->nama_mk }}</h4>
        <p class="text-sm text-slate-500 mt-1">Kelas {{ $k->nama_kelas }} &middot; {{ $k->hari }}, {{ \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') }}</p>
        <a href="{{ route('dosen.sesi.index', $k) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-900">
            Kelola Absensi
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
    @empty
    <p class="text-slate-400 col-span-full text-center py-10">Anda belum mengampu kelas apapun.</p>
    @endforelse
</div>
@endsection
