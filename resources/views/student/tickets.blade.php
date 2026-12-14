@extends('layouts.app')

@section('title', 'Tiket Digital Saya — EventKampus UINSI')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Tiket Digital Saya</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar seluruh tiket kegiatan kampus resmi Anda dengan QR Code unik.</p>
        </div>
        <a href="{{ route('events.explore') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-[#7867F5] text-white hover:bg-[#6755e3] transition-colors shrink-0">
            Daftar Event Lainnya
        </a>
    </div>

    @if ($tickets->isEmpty())
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-[#7867F5] flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
            </div>
            <h3 class="text-base font-bold text-slate-900">Belum Ada Tiket</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Anda belum memiliki tiket event kampus aktif saat ini.</p>
            <a href="{{ route('events.explore') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#10172B] text-white">Jelajah Event Kampus Sekarang</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($tickets as $ticket)
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg transition-all p-6 flex flex-col justify-between relative overflow-hidden">
                    <!-- Top Status Badge -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ $ticket->status === 'valid' ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : ($ticket->status === 'used' ? 'bg-amber-100 text-amber-700 border border-amber-200' : 'bg-rose-100 text-rose-700 border border-rose-200') }}">
                            {{ $ticket->status === 'valid' ? '● Siap Check-In' : ($ticket->status === 'used' ? '✓ Sudah Digunakan' : 'Dibatalkan') }}
                        </span>
                        <span class="text-xs font-mono text-slate-400">{{ $ticket->ticket_code }}</span>
                    </div>

                    <div class="space-y-2 mb-6">
                        <span class="text-[11px] font-bold text-[#7867F5] bg-[#7867F5]/10 px-2.5 py-0.5 rounded-md">
                            {{ $ticket->event->category->name }}
                        </span>
                        <h3 class="font-bold text-base text-slate-900 line-clamp-2 leading-snug">
                            {{ $ticket->event->title }}
                        </h3>
                        <p class="text-xs text-slate-500">
                            {{ $ticket->event->start_date->translatedFormat('l, d F Y') }} • {{ $ticket->event->start_date->translatedFormat('H:i') }} WITA
                        </p>
                        <p class="text-xs text-slate-500 truncate">
                            📍 {{ $ticket->event->location_name }}
                        </p>
                        <p class="text-xs font-semibold text-slate-700 pt-1">
                            Jenis: <span class="text-[#7867F5]">{{ $ticket->ticketType->name }}</span>
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div class="text-[11px] text-slate-400">
                            @if ($ticket->checkIn)
                                Check-in: {{ $ticket->checkIn->check_in_time->translatedFormat('d M, H:i') }}
                            @else
                                Belum scan
                            @endif
                        </div>
                        <a href="{{ route('student.tickets.show', $ticket->ticket_code) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#10172B] hover:bg-[#7867F5] text-white transition-colors">
                            <svg class="w-3.5 h-3.5 text-[#22BFA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            Tampilkan QR
                        </a>
                        <a href="{{ route('student.tickets.pdf', $ticket->ticket_code) }}" class="text-xs font-bold text-[#7867F5] hover:underline">
                            PDF
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
@endsection
