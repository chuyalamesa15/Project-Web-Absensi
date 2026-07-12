@extends('layouts.app')
@section('page-title', 'Sesi Absensi - ' . $kelasItem->nama_kelas)
@section('content')
<div x-data="{ open: false }">
    <div class="flex justify-between items-center mb-5">
        <p class="text-sm text-slate-500">{{ $kelasItem->mataKuliah->nama_mk }} &middot; Kelas {{ $kelasItem->nama_kelas }}</p>
        <button @click="open = true" class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buka Sesi Baru
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-slate-500 bg-slate-50">
                    <th class="px-5 py-3 font-medium">Pertemuan</th>
                    <th class="px-5 py-3 font-medium">Tanggal</th>
                    <th class="px-5 py-3 font-medium">Jam</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium text-right">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sesis as $s)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="px-5 py-3 font-medium text-slate-700">Ke-{{ $s->pertemuan_ke }}</td>
                        <td class="px-5 py-3">{{ \Carbon\Carbon::parse($s->tanggal)->format('d M Y') }}</td>
                        <td class="px-5 py-3 text-slate-500">{{ \Carbon\Carbon::parse($s->jam_mulai)->format('H:i') }}-{{ \Carbon\Carbon::parse($s->jam_selesai)->format('H:i') }}</td>
                        <td class="px-5 py-3">
                            <form method="POST" action="{{ route('dosen.sesi.toggle', [$kelasItem, $s]) }}">
                                @csrf
                                <button class="text-xs px-2 py-1 rounded-full {{ $s->status_buka ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $s->status_buka ? 'TERBUKA' : 'DITUTUP' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('dosen.absensi.edit', [$kelasItem, $s]) }}" class="text-brand-600 hover:text-brand-800 text-xs font-semibold">Input Kehadiran</a>
                                <form method="POST" action="{{ route('dosen.sesi.destroy', [$kelasItem, $s]) }}" onsubmit="return confirm('Hapus sesi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 text-xs font-semibold">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada sesi absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal buka sesi -->
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div @click.away="open = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            <h3 class="font-display font-semibold text-lg text-slate-800 mb-4">Buka Sesi Absensi Baru</h3>
            <form method="POST" action="{{ route('dosen.sesi.store', $kelasItem) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Pertemuan ke-</label>
                    <input type="number" name="pertemuan_ke" min="1" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal</label>
                    <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Jam Mulai</label>
                        <input type="time" name="jam_mulai" required value="{{ \Carbon\Carbon::parse($kelasItem->jam_mulai)->format('H:i') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Jam Selesai</label>
                        <input type="time" name="jam_selesai" required value="{{ \Carbon\Carbon::parse($kelasItem->jam_selesai)->format('H:i') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">Buka Sesi</button>
                    <button type="button" @click="open = false" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:bg-slate-100 transition">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
