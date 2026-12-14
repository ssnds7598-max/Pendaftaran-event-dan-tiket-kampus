@extends('layouts.admin')

@section('title', 'Manajemen Tiket — Admin EventKampus UINSI')
@section('page_title', 'Manajemen Tiket & Kuota')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Jenis Tiket & Kuota Event</h2>
            <p class="text-xs text-slate-500 mt-0.5">Atur harga, kuota maksimal, dan ketersediaan tiket per kegiatan kampus.</p>
        </div>
    </div>

    <!-- Filter by Event -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.tickets.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2">
                <select name="event_id" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                    <option value="">Semua Event Kampus</option>
                    @foreach ($events as $ev)
                        <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#10172B] text-white">Filter Event</button>
                <a href="{{ route('admin.tickets.index') }}" class="py-2 px-3 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tickets Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($ticketTypes as $tt)
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold {{ $tt->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $tt->is_active ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                        <span class="text-xs font-bold {{ $tt->isFree() ? 'text-[#22BFA3]' : 'text-slate-900' }}">
                            {{ $tt->formatted_price }}
                        </span>
                    </div>

                    <h3 class="font-bold text-base text-slate-900">{{ $tt->name }}</h3>
                    <p class="text-xs text-[#7867F5] font-medium mt-0.5 line-clamp-1">{{ $tt->event->title }}</p>

                    <!-- Quota Progress Bar -->
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-slate-500 text-[11px]">Terjual: <strong>{{ $tt->tickets_count }}</strong></span>
                            <span class="text-slate-500 text-[11px]">Sisa: <strong class="text-[#22BFA3]">{{ $tt->remaining_quota }}</strong> / {{ $tt->quota }}</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            @php
                                $pct = $tt->quota > 0 ? min(100, round((($tt->quota - $tt->remaining_quota) / $tt->quota) * 100)) : 0;
                            @endphp
                            <div class="h-full bg-gradient-to-r from-[#7867F5] to-[#22BFA3] rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Update Modal/Form Trigger -->
                <div x-data="{ editing: false }" class="pt-3 border-t border-slate-100">
                    <button @click="editing = !editing" class="w-full py-2 px-3 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors cursor-pointer">
                        Sesuaikan Kuota & Harga
                    </button>

                    <div x-show="editing" x-transition class="mt-3 p-3 bg-slate-50 rounded-2xl border border-slate-200">
                        <form method="POST" action="{{ route('admin.tickets.update', $tt->id) }}" class="space-y-3">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Nama Tiket</label>
                                <input type="text" name="name" value="{{ $tt->name }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white">
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Harga (Rp)</label>
                                    <input type="number" name="price" value="{{ $tt->price }}" required min="0" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Total Kuota</label>
                                    <input type="number" name="quota" value="{{ $tt->quota }}" required min="1" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Maks/Order</label>
                                    <input type="number" name="max_tickets_per_order" value="{{ $tt->max_tickets_per_order }}" required min="1" max="10" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white">
                                </div>
                                <div class="flex items-center pt-4">
                                    <label class="flex items-center gap-1.5 text-[11px] font-bold text-slate-700 cursor-pointer">
                                        <input type="checkbox" name="is_active" value="1" {{ $tt->is_active ? 'checked' : '' }} class="rounded-sm border-slate-300 text-[#7867F5]">
                                        <span>Aktif</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <button type="submit" class="flex-1 py-1.5 px-3 rounded-lg text-xs font-bold bg-[#7867F5] text-white">Simpan</button>
                                <button type="button" @click="editing = false" class="py-1.5 px-2 rounded-lg text-xs font-semibold bg-slate-200 text-slate-700">Tutup</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div>
        {{ $ticketTypes->links() }}
    </div>
</div>
@endsection
