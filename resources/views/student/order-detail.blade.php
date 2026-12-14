@extends('layouts.app')

@section('title', 'Detail Pesanan: ' . $order->order_number . ' — EventKampus UINSI')

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6">
    <div class="mb-6">
        <a href="{{ route('student.registrations.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Riwayat Pendaftaran
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl overflow-hidden">
        <!-- Invoice Header -->
        <div class="p-6 sm:p-8 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold text-[#22BFA3] uppercase tracking-wider">Faktur Pendaftaran Event</p>
                <h1 class="text-xl sm:text-2xl font-black mt-1 font-mono">{{ $order->order_number }}</h1>
                <p class="text-xs text-slate-400 mt-1">Dibuat pada: {{ $order->created_at->translatedFormat('d F Y, H:i') }} WITA</p>
            </div>

            <div class="text-right">
                <span class="inline-block px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider
                    {{ $order->status === 'paid' ? 'bg-[#22BFA3] text-slate-900' : ($order->status === 'pending' ? 'bg-amber-400 text-slate-900' : 'bg-rose-500 text-white') }}">
                    STATUS: {{ strtoupper($order->status) }}
                </span>
                @if ($order->expires_at && $order->isPending())
                    <p class="text-[11px] text-amber-300 mt-1">Batas Bayar: {{ $order->expires_at->translatedFormat('H:i') }} WITA</p>
                @endif
            </div>
        </div>

        <!-- Event Summary -->
        <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/50">
            <div>
                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-[#7867F5]/10 text-[#7867F5]">
                    {{ $order->event->category->name }}
                </span>
                <h2 class="text-lg font-bold text-slate-900 mt-1">{{ $order->event->title }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    📍 {{ $order->event->location_name }} • 📅 {{ $order->event->start_date->translatedFormat('d M Y, H:i') }} WITA
                </p>
            </div>

            <a href="{{ route('events.show', $order->event->slug) }}" class="text-xs font-bold text-[#7867F5] hover:underline shrink-0">
                Lihat Halaman Event &rarr;
            </a>
        </div>

        <!-- Items Table -->
        <div class="p-6 sm:p-8">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Rincian Tiket</h3>
            <div class="border border-slate-200 rounded-2xl overflow-hidden mb-6">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Jenis Tiket</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-right">Harga Satuan</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->ticketType->name }}</td>
                                <td class="px-4 py-3 text-center font-bold">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right">
                                    {{ $item->unit_price === 0 ? 'Gratis' : 'Rp ' . number_format($item->unit_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold">
                                    {{ $item->subtotal === 0 ? 'Rp 0' : 'Rp ' . number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 font-bold border-t border-slate-200 text-slate-900">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right">Total Pembayaran:</td>
                            <td class="px-4 py-3 text-right text-sm {{ $order->total_amount === 0 ? 'text-[#22BFA3]' : 'text-slate-900' }}">
                                {{ $order->formatted_total }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Action Area: Pending Payment or Tickets List -->
            @if ($order->isPending())
                <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-center space-y-4">
                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-base text-amber-900">Menunggu Pembayaran</h4>
                        <p class="text-xs text-amber-700 mt-1 max-w-md mx-auto">
                            Pesanan Anda sedang menunggu penyelesaian pembayaran melalui Midtrans sebesar <strong>{{ $order->formatted_total }}</strong>.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                        @if ($order->payment && $order->payment->payment_url)
                            <a href="{{ $order->payment->payment_url }}" class="w-full sm:w-auto px-6 py-3 rounded-xl text-xs font-bold bg-[#7867F5] hover:bg-[#6755e3] text-white shadow-md shadow-[#7867F5]/25 transition-all">
                                Lanjutkan Pembayaran di Midtrans &rarr;
                            </a>
                        @else
                            <p class="text-xs font-semibold text-rose-700">Tautan pembayaran belum tersedia. Silakan hubungi admin sebelum mencoba mendaftar ulang.</p>
                        @endif
                    </div>
                </div>
            @elseif ($order->isPaid())
                <div class="space-y-4">
                    <h4 class="font-bold text-sm text-slate-900">Tiket Digital yang Diterbitkan ({{ $order->tickets->count() }} Tiket):</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($order->tickets as $ticket)
                            <div class="p-4 rounded-2xl border border-slate-200 bg-[#F4F5FA] flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-sm">
                                        {{ strtoupper($ticket->status) }}
                                    </span>
                                    <p class="font-mono font-bold text-slate-900 text-xs mt-1">{{ $ticket->ticket_code }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $ticket->ticketType->name }}</p>
                                </div>
                                <a href="{{ route('student.tickets.show', $ticket->ticket_code) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-[#10172B] hover:bg-[#7867F5] text-white transition-colors">
                                    Lihat QR
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
