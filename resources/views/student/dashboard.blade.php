@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa — EventKampus UINSI')

@section('content')
<section class="relative isolate overflow-hidden bg-[radial-gradient(ellipse_at_top_right,rgba(120,103,245,0.12),transparent_35%),linear-gradient(135deg,#f3f0e9_0%,#f8f6f1_52%,#eeecf5_100%)] py-10">
    <div class="pointer-events-none absolute -left-32 top-72 h-80 w-80 rounded-full bg-[#22BFA3]/[0.07] blur-3xl"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <!-- Welcome Header Banner -->
    <div class="bg-gradient-to-br from-[#0a0f1d] via-[#18223C] to-[#342d62] rounded-3xl p-8 text-white shadow-2xl shadow-[#10172B]/20 mb-8 relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-60 h-60 bg-[#22BFA3]/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-semibold backdrop-blur-xs text-[#22BFA3]">
                    <span class="w-2 h-2 rounded-full bg-[#22BFA3]"></span>
                    Mahasiswa Terverifikasi UINSI
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Halo, {{ $user->name }}!</h1>
                <p class="text-xs sm:text-sm text-slate-300">
                    NIM: <strong>{{ $user->nim ?? '-' }}</strong> • {{ $user->faculty ?? 'UINSI Samarinda' }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('events.explore') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#22BFA3] hover:bg-[#1ca58d] text-slate-900 shadow-md transition-all">
                    Jelajah Event Baru
                </a>
                <a href="{{ route('student.tickets.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-white/15 hover:bg-white/25 text-white backdrop-blur-xs transition-all">
                    Tiket Saya
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-[#fffdf8] rounded-2xl border border-white p-6 shadow-lg shadow-slate-900/[0.04] flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-100 text-[#7867F5] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Tiket Aktif</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $activeTicketsCount }}</p>
            </div>
        </div>

        <div class="bg-[#fffdf8] rounded-2xl border border-white p-6 shadow-lg shadow-slate-900/[0.04] flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-teal-100 text-[#22BFA3] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Event Diikuti</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $totalRegisteredEvents }}</p>
            </div>
        </div>

        <div class="bg-[#fffdf8] rounded-2xl border border-white p-6 shadow-lg shadow-slate-900/[0.04] flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Sudah Check-In</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $usedTicketsCount }}</p>
            </div>
        </div>
    </div>

    <!-- Active Tickets & Upcoming Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Upcoming Tickets -->
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">Tiket Digital Aktif Anda</h3>
                <a href="{{ route('student.tickets.index') }}" class="text-xs font-bold text-[#7867F5] hover:underline">Semua Tiket &rarr;</a>
            </div>

            @if ($upcomingTickets->isEmpty())
                <div class="bg-[#fffdf8] rounded-2xl border border-white p-8 text-center shadow-lg shadow-slate-900/[0.04]">
                    <p class="text-xs text-slate-500 mb-3">Anda belum memiliki tiket event mendatang yang aktif.</p>
                    <a href="{{ route('events.explore') }}" class="inline-block px-4 py-2 rounded-xl text-xs font-bold bg-[#7867F5] text-white">Cari & Daftar Event Kampus</a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($upcomingTickets as $ticket)
                        <div class="bg-[#fffdf8] rounded-2xl border border-white p-6 shadow-lg shadow-slate-900/[0.04] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">
                                        Valid / Siap Check-In
                                    </span>
                                    <span class="text-xs text-slate-400 font-mono">{{ $ticket->ticket_code }}</span>
                                </div>
                                <h4 class="font-bold text-base text-slate-900 leading-snug">{{ $ticket->event->title }}</h4>
                                <p class="text-xs text-slate-500">
                                    {{ $ticket->event->start_date->translatedFormat('d F Y, H:i') }} WITA • {{ $ticket->event->location_name }}
                                </p>
                                <p class="text-[11px] text-[#7867F5] font-semibold">Jenis: {{ $ticket->ticketType->name }}</p>
                            </div>

                            <a href="{{ route('student.tickets.show', $ticket->ticket_code) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#10172B] hover:bg-[#7867F5] text-white transition-colors shrink-0">
                                <svg class="w-4 h-4 text-[#22BFA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                Buka QR Code Tiket
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Registrations / Orders -->
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">Riwayat Pendaftaran</h3>
                <a href="{{ route('student.registrations.index') }}" class="text-xs font-bold text-[#7867F5] hover:underline">Semua &rarr;</a>
            </div>

            <div class="bg-[#fffdf8] rounded-2xl border border-white p-5 shadow-lg shadow-slate-900/[0.04] space-y-4">
                @if ($recentOrders->isEmpty())
                    <p class="text-xs text-slate-500 text-center py-4">Belum ada riwayat pesanan.</p>
                @else
                    @foreach ($recentOrders as $order)
                        <div class="p-3 rounded-xl bg-[#f3f0e9] border border-[#ebe7df] flex items-center justify-between text-xs">
                            <div>
                                <p class="font-bold text-slate-900 truncate max-w-[180px]">{{ $order->event->title }}</p>
                                <p class="text-[11px] text-slate-500 font-mono">{{ $order->order_number }}</p>
                                <p class="text-[11px] font-semibold text-slate-700 mt-0.5">{{ $order->formatted_total }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $order->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ strtoupper($order->status) }}
                                </span>
                                <a href="{{ route('student.orders.show', $order->id) }}" class="block text-[11px] font-bold text-[#7867F5] hover:underline mt-1">Detail &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    </div>
</section>
@endsection
