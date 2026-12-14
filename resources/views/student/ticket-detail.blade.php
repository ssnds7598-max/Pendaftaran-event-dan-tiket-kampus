@extends('layouts.app')

@section('title', 'Tiket Digital: ' . $ticket->ticket_code . ' — EventKampus UINSI')

@section('content')
<div class="py-10 max-w-3xl mx-auto px-4 sm:px-6">
    <!-- Back Navigation -->
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('student.tickets.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Tiket
        </a>
        <div class="flex items-center gap-2">
        <a href="{{ route('student.tickets.pdf', $ticket->ticket_code) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-[#7867F5] text-white hover:bg-[#6755e3] shadow-xs">
            Unduh PDF
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 shadow-xs cursor-pointer">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak / Simpan PDF
        </button>
        </div>
    </div>

    <!-- Digital Boarding Pass Container -->
    <div id="printable-ticket" class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl overflow-hidden relative">
        <!-- Ticket Top Banner (Midnight Navy) -->
        <div class="bg-gradient-to-r from-[#10172B] via-[#18223C] to-[#7867F5] text-white p-6 sm:p-8 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#22BFA3]/20 border border-[#22BFA3]/30 flex items-center justify-center text-[#22BFA3]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="font-extrabold text-base tracking-tight">Event<span class="text-[#7867F5]">Kampus</span> UINSI</span>
                        <p class="text-[10px] text-slate-300 font-medium">Digital Campus Event Pass</p>
                    </div>
                </div>

                <!-- Status Badge -->
                <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider
                    {{ $ticket->status === 'valid' ? 'bg-[#22BFA3] text-slate-900 shadow-md shadow-[#22BFA3]/30' : ($ticket->status === 'used' ? 'bg-amber-400 text-slate-900' : 'bg-rose-500 text-white') }}">
                    {{ $ticket->status === 'valid' ? '● TIKET VALID' : ($ticket->status === 'used' ? '✓ TELAH CHECK-IN' : 'DIBATALKAN') }}
                </span>
            </div>

            <div class="mt-6">
                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-white/15 text-white backdrop-blur-xs">
                    {{ $ticket->event->category->name }}
                </span>
                <h2 class="text-xl sm:text-2xl font-black mt-2 leading-tight">{{ $ticket->event->title }}</h2>
                <p class="text-xs text-slate-300 mt-1">Penyelenggara: {{ $ticket->event->organizer_name }}</p>
            </div>
        </div>

        <!-- Perforated Line Decoration -->
        <div class="relative flex items-center justify-between bg-white px-4">
            <div class="w-6 h-6 rounded-full bg-[#F4F5FA] -ml-7 border-r border-slate-200"></div>
            <div class="w-full border-b-2 border-dashed border-slate-200 my-2"></div>
            <div class="w-6 h-6 rounded-full bg-[#F4F5FA] -mr-7 border-l border-slate-200"></div>
        </div>

        <!-- Ticket Body Details -->
        <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            <!-- Left Info (2 Cols) -->
            <div class="md:col-span-2 space-y-5">
                <!-- Student Identity -->
                <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Mahasiswa</p>
                        <p class="font-extrabold text-slate-900 text-sm mt-0.5">{{ $ticket->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIM Mahasiswa</p>
                        <p class="font-extrabold text-[#7867F5] text-sm mt-0.5 font-mono">{{ $ticket->user->nim ?? '-' }}</p>
                    </div>
                </div>

                <!-- Faculty & Study Program -->
                <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Fakultas</p>
                        <p class="font-semibold text-slate-800 text-xs mt-0.5">{{ $ticket->user->faculty ?? 'UINSI Samarinda' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Program Studi</p>
                        <p class="font-semibold text-slate-800 text-xs mt-0.5">{{ $ticket->user->study_program ?? '-' }}</p>
                    </div>
                </div>

                <!-- Event Date & Venue -->
                <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Waktu Pelaksanaan</p>
                        <p class="font-bold text-slate-900 text-xs mt-0.5">{{ $ticket->event->start_date->translatedFormat('d M Y, H:i') }} WITA</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lokasi / Venue</p>
                        <p class="font-bold text-slate-900 text-xs mt-0.5">{{ $ticket->event->location_name }}</p>
                    </div>
                </div>

                <!-- Ticket Code & Type -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor Tiket</p>
                        <p class="font-black text-slate-900 text-sm font-mono mt-0.5">{{ $ticket->ticket_code }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Tiket</p>
                        <p class="font-bold text-[#22BFA3] text-sm mt-0.5">{{ $ticket->ticketType->name }}</p>
                    </div>
                </div>

                @if ($ticket->checkIn)
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                        <p class="font-bold">Informasi Check-In:</p>
                        <p class="text-[11px] mt-0.5">Diverifikasi pada: {{ $ticket->checkIn->check_in_time->translatedFormat('d F Y, H:i:s') }} WITA</p>
                    </div>
                @endif
            </div>

            <!-- Right: QR Code Visual (1 Col) -->
            <div class="flex flex-col items-center justify-center p-4 bg-slate-50 rounded-2xl border border-slate-200/80 text-center">
                <div class="p-2 bg-white rounded-xl shadow-xs border border-slate-200 mb-3">
                    {!! $ticket->getQrCodeSvg(180) !!}
                </div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Pindai Saat Masuk</p>
                <p class="text-[9px] font-mono text-slate-400 mt-1 truncate max-w-[180px]">{{ $ticket->qr_token }}</p>
            </div>
        </div>

        <!-- Ticket Footer Notice -->
        <div class="bg-slate-50 border-t border-slate-100 px-8 py-4 text-center text-xs text-slate-500">
            Tunjukkan tiket digital ini kepada panitia event di pintu masuk untuk dilakukan pemindaian (QR Scan). Tiket hanya berlaku untuk 1 kali penggunaan.
        </div>
    </div>
</div>
@endsection
