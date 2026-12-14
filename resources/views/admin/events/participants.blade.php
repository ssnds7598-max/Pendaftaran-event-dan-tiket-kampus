@extends('layouts.admin')

@section('title', 'Peserta Event: ' . $event->title . ' — Admin EventKampus UINSI')
@section('page_title', 'Daftar Peserta Terdaftar')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
            &larr; Kembali ke Daftar Event
        </a>
    </div>

    <!-- Event Banner -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-[#7867F5]/10 text-[#7867F5]">
                {{ $event->category->name }}
            </span>
            <h2 class="text-xl font-bold text-slate-900 mt-1">{{ $event->title }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                📅 {{ $event->start_date->translatedFormat('d F Y, H:i') }} WITA • 📍 {{ $event->location_name }}
            </p>
        </div>

        <div class="flex items-center gap-4 text-xs font-bold">
            <div class="text-center px-4 py-2 rounded-2xl bg-slate-50 border border-slate-100">
                <p class="text-slate-400 text-[10px] uppercase">Total Peserta</p>
                <p class="text-lg text-slate-900">{{ $totalRegistered }}</p>
            </div>
            <div class="text-center px-4 py-2 rounded-2xl bg-teal-50 border border-teal-100 text-[#22BFA3]">
                <p class="text-teal-600 text-[10px] uppercase">Telah Check-In</p>
                <p class="text-lg text-[#22BFA3]">{{ $totalCheckedIn }}</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.events.participants', $event->id) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor tiket, nama mahasiswa, NIM..."
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>
            <div class="flex items-center gap-2">
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                    <option value="">Semua Status</option>
                    <option value="valid" {{ request('status') == 'valid' ? 'selected' : '' }}>Valid (Belum Scan)</option>
                    <option value="used" {{ request('status') == 'used' ? 'selected' : '' }}>Used (Sudah Check-In)</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#10172B] text-white">Filter</button>
            </div>
        </form>
    </div>

    <!-- Participants Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Nomor Tiket</th>
                        <th class="px-6 py-4">Nama Mahasiswa</th>
                        <th class="px-6 py-4">NIM</th>
                        <th class="px-6 py-4">Fakultas / Prodi</th>
                        <th class="px-6 py-4">Jenis Tiket</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Waktu Check-In</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tickets as $t)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                {{ $t->ticket_code }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $t->user->name }}
                            </td>
                            <td class="px-6 py-4 font-mono text-[#7867F5] font-semibold">
                                {{ $t->user->nim ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-800 font-medium">{{ $t->user->faculty ?? 'UINSI Samarinda' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $t->user->study_program ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700">
                                {{ $t->ticketType->name }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                    {{ $t->status === 'valid' ? 'bg-emerald-100 text-emerald-700' : ($t->status === 'used' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $t->status === 'valid' ? 'Siap Masuk' : ($t->status === 'used' ? 'Telah Check-In' : $t->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                @if ($t->checkIn)
                                    <span class="font-semibold text-slate-900 block">{{ $t->checkIn->check_in_time->translatedFormat('H:i:s') }} WITA</span>
                                    <span class="text-[10px] text-slate-400">By: {{ $t->checkIn->scannedByUser->name ?? 'Panitia' }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum hadir</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                Belum ada peserta yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $tickets->links() }}
    </div>
</div>
@endsection
