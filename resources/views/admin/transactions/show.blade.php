@extends('layouts.admin')

@section('title', 'Detail Transaksi: ' . $order->order_number . ' — Admin EventKampus')
@section('page_title', 'Detail Transaksi Pesanan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
            &larr; Kembali ke Daftar Transaksi
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <!-- Top Banner -->
        <div class="p-6 bg-[#10172B] text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold text-[#22BFA3] uppercase tracking-wider">Nomor Transaksi</p>
                <h2 class="text-xl font-mono font-bold">{{ $order->order_number }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">Dibuat: {{ $order->created_at->translatedFormat('d F Y, H:i') }} WITA</p>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase
                    {{ $order->status === 'paid' ? 'bg-[#22BFA3] text-slate-900' : 'bg-amber-400 text-slate-900' }}">
                    {{ $order->status }}
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Student & Event Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-4 rounded-2xl bg-slate-50 border border-slate-200/60 text-xs">
                <div>
                    <h4 class="font-bold text-slate-400 uppercase text-[10px] mb-2">Informasi Mahasiswa</h4>
                    <p class="font-bold text-slate-900 text-sm">{{ $order->user->name }}</p>
                    <p class="text-slate-600 font-mono mt-0.5">NIM: {{ $order->user->nim ?? '-' }}</p>
                    <p class="text-slate-500">{{ $order->user->email }}</p>
                    <p class="text-slate-500">{{ $order->user->phone_number ?? '-' }}</p>
                    <p class="text-slate-600 font-medium mt-1">{{ $order->user->faculty ?? 'UINSI Samarinda' }} ({{ $order->user->study_program ?? '-' }})</p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-400 uppercase text-[10px] mb-2">Informasi Event</h4>
                    <p class="font-bold text-slate-900 text-sm">{{ $order->event->title }}</p>
                    <p class="text-slate-500 mt-0.5">Kategori: {{ $order->event->category->name }}</p>
                    <p class="text-slate-500">Jadwal: {{ $order->event->start_date->translatedFormat('d M Y, H:i') }} WITA</p>
                    <p class="text-slate-500">Lokasi: {{ $order->event->location_name }}</p>
                </div>
            </div>

            <!-- Items -->
            <div>
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Rincian Tiket</h4>
                <div class="border border-slate-200 rounded-2xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Nama Tiket</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-right">Harga Satuan</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($order->items as $it)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $it->ticketType->name }}</td>
                                    <td class="px-4 py-3 text-center font-bold">{{ $it->quantity }}</td>
                                    <td class="px-4 py-3 text-right">{{ $it->unit_price === 0 ? 'Gratis' : 'Rp ' . number_format($it->unit_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right font-bold">{{ $it->subtotal === 0 ? 'Rp 0' : 'Rp ' . number_format($it->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 font-bold border-t border-slate-200">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right">Total Transaksi:</td>
                                <td class="px-4 py-3 text-right text-sm text-[#7867F5]">{{ $order->formatted_total }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Payment Reference -->
            @if ($order->payment)
                <div class="p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100 text-xs space-y-1">
                    <p class="font-bold text-indigo-900">Data Gateway Pembayaran:</p>
                    <p class="text-slate-600">Metode: <strong class="text-indigo-700 uppercase">{{ $order->payment->payment_method }}</strong></p>
                    <p class="text-slate-600">Referensi Pembayaran: <strong class="font-mono text-indigo-700">{{ $order->payment->payment_reference }}</strong></p>
                    @if ($order->payment->paid_at)
                        <p class="text-slate-600">Waktu Bayar: <strong>{{ $order->payment->paid_at->translatedFormat('d M Y, H:i:s') }} WITA</strong></p>
                    @endif
                </div>
            @endif

            <!-- Tickets Generated -->
            @if ($order->tickets->isNotEmpty())
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Tiket yang Diterbitkan ({{ $order->tickets->count() }})</h4>
                    <div class="space-y-2">
                        @foreach ($order->tickets as $tk)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-mono font-bold text-slate-900">{{ $tk->ticket_code }}</span>
                                    <span class="text-slate-500 ml-2">({{ $tk->ticketType->name }})</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tk->status === 'valid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $tk->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
