@extends('layouts.app')
@section('page-title', 'Riwayat Absensi')
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-slate-500 bg-slate-50">
                <th class="px-5 py-3 font-medium">Mata Kuliah</th>
                <th class="px-5 py-3 font-medium">Pertemuan</th>
                <th class="px-5 py-3 font-medium">Tanggal</th>
                <th class="px-5 py-3 font-medium">Status</th>
                <th class="px-5 py-3 font-medium">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($riwayat as $r)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-5 py-3">{{ $r->sesiAbsensi->kelas->mataKuliah->nama_mk }}</td>
                    <td class="px-5 py-3">Ke-{{ $r->sesiAbsensi->pertemuan_ke }}</td>
                    <td class="px-5 py-3">{{ \Carbon\Carbon::parse($r->sesiAbsensi->tanggal)->format('d M Y') }}</td>
                    <td class="px-5 py-3">
                        @php $badge = ['hadir'=>'bg-emerald-50 text-emerald-600','sakit'=>'bg-amber-50 text-amber-600','izin'=>'bg-indigo-50 text-indigo-600','alpa'=>'bg-red-50 text-red-600']; @endphp
                        <span class="text-xs px-2 py-1 rounded-full {{ $badge[$r->status] }}">{{ strtoupper($r->status) }}</span>
                    </td>
                    <td class="px-5 py-3">
                        @if($r->sesiAbsensi->status_buka && $r->status === 'alpa')
                        <form method="POST" action="{{ route('mahasiswa.absensi.update', $r) }}" enctype="multipart/form-data" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <select name="status" class="rounded-lg border border-slate-200 px-2 py-1 text-xs">
                                <option value="hadir">Hadir</option>
                                <option value="sakit">Sakit</option>
                                <option value="izin">Izin</option>
                            </select>
                            <input type="file" name="bukti" class="text-xs w-28">
                            <button class="text-xs font-semibold text-brand-600 hover:text-brand-800">Kirim</button>
                        </form>
                        @else
                        <span class="text-xs text-slate-400">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada riwayat absensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5 border-t border-slate-100">{{ $riwayat->links() }}</div>
</div>
@endsection
