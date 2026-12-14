@extends('layouts.admin')

@section('title', 'Transaksi & Pendaftaran — Admin EventKampus UINSI')
@section('page_title', 'Transaksi & Pendaftaran Mahasiswa')

@section('content')
<div class="space-y-6">
    <!-- Stats Row -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Total Pesanan</p>
            <p class="text-xl font-black text-slate-900 mt-0.5">{{ $stats['total_transactions'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Lunas / Berhasil</p>
            <p class="text-xl font-black text-emerald-600 mt-0.5">{{ $stats['paid_transactions'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Pending Bayar</p>
            <p class="text-xl font-black text-amber-500 mt-0.5">{{ $stats['pending_transactions'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Total Pendapatan</p>
            <p class="text-xl font-black text-slate-900 mt-0.5">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor order, nama mahasiswa, NIM..."
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                    <option value="">Semua Status</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid (Lunas)</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#10172B] text-white">Filter</button>
                <a href="{{ route('admin.transactions.index') }}" class="py-2 px-3 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Nomor Order</th>
                        <th class="px-6 py-4">Mahasiswa</th>
                        <th class="px-6 py-4">Event</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $o)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                {{ $o->order_number }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $o->user->name }}</p>
                                <p class="text-[11px] font-mono text-[#7867F5]">NIM: {{ $o->user->nim ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800 line-clamp-1">{{ $o->event->title }}</p>
                                <p class="text-[11px] text-slate-400">{{ $o->items->sum('quantity') }} Tiket</p>
                            </td>
                            <td class="px-6 py-4 font-bold {{ $o->total_amount === 0 ? 'text-[#22BFA3]' : 'text-slate-900' }}">
                                {{ $o->formatted_total }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                    {{ $o->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($o->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $o->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $o->created_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.transactions.show', $o->id) }}" class="inline-flex items-center gap-1 font-bold text-[#7867F5] hover:underline">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                Belum ada transaksi yang sesuai kriteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
