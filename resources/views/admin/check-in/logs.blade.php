@extends('layouts.admin')

@section('title', 'Riwayat Check-In — Admin EventKampus UINSI')
@section('page_title', 'Riwayat Check-In & Validasi')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Riwayat Check-In Peserta</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar rekaman waktu presensi pemindaian tiket di seluruh venue kampus.</p>
        </div>
        <a href="{{ route('admin.scanner.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#22BFA3] text-slate-900 hover:bg-[#1ca58d] transition-colors">
            Buka Scanner Kamera
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.checkins.logs') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor tiket, nama mahasiswa, NIM..."
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>
            <div>
                <select name="event_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                    <option value="">Semua Event Kampus</option>
                    @foreach ($events as $ev)
                        <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#10172B] text-white">Filter</button>
                <a href="{{ route('admin.checkins.logs') }}" class="py-2 px-3 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Waktu Check-In</th>
                        <th class="px-6 py-4">Mahasiswa</th>
                        <th class="px-6 py-4">NIM</th>
                        <th class="px-6 py-4">Event</th>
                        <th class="px-6 py-4">Nomor Tiket</th>
                        <th class="px-6 py-4">Petugas Scanner</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($checkIns as $ci)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-900">
                                <span class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-700">
                                    {{ $ci->check_in_time->translatedFormat('d M Y, H:i:s') }} WITA
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $ci->ticket->user->name }}
                            </td>
                            <td class="px-6 py-4 font-mono text-[#7867F5] font-semibold">
                                {{ $ci->ticket->user->nim ?? '-' }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800 line-clamp-1">
                                {{ $ci->event->title }}
                            </td>
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                {{ $ci->ticket->ticket_code }}
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $ci->scannedByUser->name ?? 'Administrator' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                Belum ada riwayat check-in yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $checkIns->links() }}
    </div>
</div>
@endsection
