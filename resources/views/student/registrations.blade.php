@extends('layouts.app')

@section('title', 'Riwayat Pendaftaran & Transaksi — EventKampus UINSI')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Pendaftaran & Transaksi</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar seluruh transaksi pemesanan tiket gratis dan berbayar Anda.</p>
    </div>

    @if ($orders->isEmpty())
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <h3 class="text-base font-bold text-slate-900">Belum Ada Transaksi</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Anda belum melakukan pendaftaran atau pemesanan tiket event.</p>
            <a href="{{ route('events.explore') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#7867F5] text-white">Jelajah Event Sekarang</a>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Nomor Order</th>
                            <th class="px-6 py-4">Event</th>
                            <th class="px-6 py-4">Total Biaya</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Tanggal Pemesanan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                    {{ $order->order_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900 leading-snug line-clamp-1">{{ $order->event->title }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $order->event->category->name }}</p>
                                </td>
                                <td class="px-6 py-4 font-bold {{ $order->total_amount === 0 ? 'text-[#22BFA3]' : 'text-slate-900' }}">
                                    {{ $order->formatted_total }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                        {{ $order->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('student.orders.show', $order->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#7867F5] hover:underline">
                                        Detail Order &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
