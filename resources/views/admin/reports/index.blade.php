@extends('layouts.admin')

@section('title', 'Laporan & Analisis — Admin EventKampus UINSI')
@section('page_title', 'Laporan & Statistik Kegiatan')

@section('content')
<div class="space-y-8">
    <!-- Top Overall Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Kegiatan</p>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $overallStats['total_events'] }}</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Tiket Terbit</p>
            <p class="text-2xl font-black text-[#7867F5] mt-1">{{ $overallStats['total_tickets'] }}</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tingkat Kehadiran</p>
            <p class="text-2xl font-black text-[#22BFA3] mt-1">{{ $overallStats['attendance_rate'] }}%</p>
            <p class="text-[10px] text-slate-400 mt-0.5">{{ $overallStats['total_attendees'] }} Peserta Hadir</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pendapatan</p>
            <p class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($overallStats['total_revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Event Report Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Rekapitulasi Kehadiran & Pendapatan Per Event</h3>
                <p class="text-xs text-slate-500 mt-0.5">Rincian performa setiap kegiatan kampus yang telah diselenggarakan.</p>
            </div>
            <button onclick="window.print()" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer">
                Cetak Laporan (Print)
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Judul Event</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4 text-center">Pendaftar</th>
                        <th class="px-6 py-4 text-center">Check-In Hadir</th>
                        <th class="px-6 py-4 text-center">Persentase</th>
                        <th class="px-6 py-4 text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($events as $ev)
                        @php
                            $rate = $ev->tickets_count > 0 ? round(($ev->check_ins_count / $ev->tickets_count) * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $ev->title }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $ev->category->name }}
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-slate-900">
                                {{ $ev->tickets_count }}
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-[#22BFA3]">
                                {{ $ev->check_ins_count }}
                            </td>
                            <td class="px-6 py-4 text-center font-bold">
                                <span class="px-2.5 py-1 rounded-full text-[10px] {{ $rate >= 50 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $rate }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($ev->orders_sum_total_amount ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Faculty Distribution Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <h3 class="text-base font-bold text-slate-900 mb-1">Sebaran Partisipasi Berdasarkan Fakultas</h3>
        <p class="text-xs text-slate-500 mb-6">Distribusi mahasiswa yang telah terdaftar aktif pada platform EventKampus UINSI.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($facultyDistribution as $fd)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <p class="text-xs font-bold text-slate-900 truncate" title="{{ $fd->faculty }}">{{ $fd->faculty }}</p>
                    <p class="text-xl font-extrabold text-[#7867F5] mt-2">{{ $fd->count }} Mahasiswa</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
