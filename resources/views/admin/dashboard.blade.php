@extends('layouts.admin')

@section('title', 'Dashboard Utama — Admin EventKampus UINSI')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="space-y-8">
    <!-- Top Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Events -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#151f33] to-[#202745] rounded-3xl border border-white/10 p-6 shadow-xl shadow-slate-900/10 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Event</p>
                <h3 class="text-3xl font-black text-white mt-1">{{ $totalEvents }}</h3>
                <p class="text-[11px] text-[#7ce2d0] font-semibold mt-1">{{ $publishedEvents }} Published</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#7867F5]/15 text-[#a99fff] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>

        <!-- Total Students -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#14262b] to-[#193c3a] rounded-3xl border border-white/10 p-6 shadow-xl shadow-slate-900/10 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Mahasiswa Terdaftar</p>
                <h3 class="text-3xl font-black text-white mt-1">{{ $totalStudents }}</h3>
                <p class="text-[11px] text-[#7ce2d0] font-semibold mt-1">UINSI Samarinda</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#22BFA3]/15 text-[#7ce2d0] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>

        <!-- Total Tickets Issued -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#211d38] to-[#302747] rounded-3xl border border-white/10 p-6 shadow-xl shadow-slate-900/10 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tiket Terbit</p>
                <h3 class="text-3xl font-black text-white mt-1">{{ $totalTicketsSold }}</h3>
                <p class="text-[11px] text-[#c2baff] font-semibold mt-1">{{ $totalCheckIns }} Telah Check-In</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#7867F5]/20 text-[#c2baff] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#18332f] to-[#1c4438] rounded-3xl border border-white/10 p-6 shadow-xl shadow-slate-900/10 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pendapatan</p>
                <h3 class="text-2xl font-black text-[#7ce2d0] mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-400 font-semibold mt-1">Tiket Berbayar</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#22BFA3]/15 text-[#7ce2d0] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Quick Actions Banner -->
    <div class="relative isolate overflow-hidden p-6 rounded-3xl bg-gradient-to-r from-[#10172B] via-[#18223C] to-[#302747] text-white shadow-xl shadow-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h4 class="font-bold text-base">Aksi Cepat Administrator</h4>
            <p class="text-xs text-slate-300 mt-0.5">Mulai pemindaian tiket peserta atau buat publikasi event kampus baru.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.scanner.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#22BFA3] text-slate-900 shadow-md hover:bg-[#1ca58d] transition-all">
                Buka QR Scanner
            </a>
            <a href="{{ route('admin.events.create') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#7867F5] text-white shadow-md hover:bg-[#6755e3] transition-all">
                + Tambah Event Baru
            </a>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-[#fffdf8] rounded-3xl border border-[#e7e2d9] p-6 shadow-[0_20px_50px_-36px_rgba(16,23,43,0.4)]">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900">Pendaftaran & Transaksi Terbaru</h3>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs font-bold text-[#7867F5] hover:underline">Semua &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach ($recentOrders as $ro)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-slate-900">{{ $ro->user->name }}</p>
                            <p class="text-[11px] text-slate-400 font-mono">{{ $ro->order_number }} • {{ $ro->event->title }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $ro->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ strtoupper($ro->status) }}
                            </span>
                            <p class="text-[11px] font-semibold text-slate-700 mt-0.5">{{ $ro->formatted_total }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Check-Ins -->
        <div class="bg-[#fffdf8] rounded-3xl border border-[#e7e2d9] p-6 shadow-[0_20px_50px_-36px_rgba(16,23,43,0.4)]">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900">Aktivitas Check-In Terbaru</h3>
                <a href="{{ route('admin.checkins.logs') }}" class="text-xs font-bold text-[#7867F5] hover:underline">Semua &rarr;</a>
            </div>

            @if ($recentCheckIns->isEmpty())
                <p class="text-xs text-slate-400 py-6 text-center">Belum ada aktivitas check-in.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentCheckIns as $ci)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-bold text-slate-900">{{ $ci->ticket->user->name }} ({{ $ci->ticket->user->nim ?? '-' }})</p>
                                <p class="text-[11px] text-slate-400 font-mono">{{ $ci->ticket->ticket_code }} • {{ $ci->event->title }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-100 text-teal-700">
                                    {{ $ci->check_in_time->translatedFormat('H:i:s') }} WITA
                                </span>
                                <p class="text-[10px] text-slate-400 mt-0.5">By: {{ $ci->scannedByUser->name ?? 'Panitia' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
