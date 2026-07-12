@extends('layouts.app')
@section('page-title', 'Dashboard Mahasiswa')
@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php $cards = [
        ['label'=>'Hadir','key'=>'hadir','color'=>'emerald'],
        ['label'=>'Sakit','key'=>'sakit','color'=>'amber'],
        ['label'=>'Izin','key'=>'izin','color'=>'indigo'],
        ['label'=>'Alpa','key'=>'alpa','color'=>'red'],
    ]; @endphp
    @foreach($cards as $c)
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <p class="text-sm text-slate-500">{{ $c['label'] }}</p>
        <p class="text-2xl font-bold font-display text-{{ $c['color'] }}-600 mt-1">{{ $rekap[$c['key']] ?? 0 }}</p>
    </div>
    @endforeach
</div>

<h3 class="font-display font-semibold text-slate-800 mb-4">Kelas yang Anda Ikuti</h3>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($kelasList as $k)
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
        <p class="text-xs font-semibold text-teal-600 uppercase tracking-wide">{{ $k->mataKuliah->kode_mk }}</p>
        <h4 class="font-display font-bold text-slate-800 mt-1">{{ $k->mataKuliah->nama_mk }}</h4>
        <p class="text-sm text-slate-500 mt-1">{{ $k->dosen->nama }} &middot; {{ $k->hari }}, {{ \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') }}</p>
    </div>
    @empty
    <p class="text-slate-400 col-span-full text-center py-10">Anda belum terdaftar di kelas manapun.</p>
    @endforelse
</div>
@endsection
