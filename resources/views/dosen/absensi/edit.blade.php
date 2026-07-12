@extends('layouts.app')
@section('page-title', 'Input Kehadiran - Pertemuan ' . $sesi->pertemuan_ke)
@section('content')
<p class="text-sm text-slate-500 mb-5">{{ $kelasItem->mataKuliah->nama_mk }} &middot; Kelas {{ $kelasItem->nama_kelas }} &middot; {{ \Carbon\Carbon::parse($sesi->tanggal)->format('d M Y') }}</p>

<form method="POST" action="{{ route('dosen.absensi.update', [$kelasItem, $sesi]) }}">
    @csrf @method('PUT')
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-slate-500 bg-slate-50">
                    <th class="px-5 py-3 font-medium">NIM</th>
                    <th class="px-5 py-3 font-medium">Nama</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium">Keterangan</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($absensis as $a)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="px-5 py-3 font-medium text-slate-700">{{ $a->mahasiswa->nim }}</td>
                        <td class="px-5 py-3">{{ $a->mahasiswa->nama }}</td>
                        <td class="px-5 py-3">
                            <select name="status[{{ $a->id }}]" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs focus:ring-2 focus:ring-brand-500 outline-none">
                                @foreach(['hadir'=>'Hadir','sakit'=>'Sakit','izin'=>'Izin','alpa'=>'Alpa'] as $val => $label)
                                    <option value="{{ $val }}" {{ $a->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-5 py-3">
                            <input type="text" name="keterangan[{{ $a->id }}]" value="{{ $a->keterangan }}" placeholder="Opsional"
                                class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-xs focus:ring-2 focus:ring-brand-500 outline-none">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="flex gap-3 mt-5">
        <button type="submit" class="bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">Simpan Kehadiran</button>
        <a href="{{ route('dosen.sesi.index', $kelasItem) }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:bg-slate-100 transition">Kembali</a>
    </div>
</form>
@endsection
