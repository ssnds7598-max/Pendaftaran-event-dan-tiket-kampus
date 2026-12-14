@extends('layouts.admin')

@section('title', 'Kelola Event — Admin EventKampus UINSI')
@section('page_title', 'Kelola Event Kampus')

@section('content')
<div class="space-y-6">
    <!-- Header with Add Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Daftar Event Kampus</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh publikasi kegiatan, jadwal, lokasi, dan tiket mahasiswa.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold bg-[#7867F5] hover:bg-[#6755e3] text-white shadow-md shadow-[#7867F5]/25 transition-all shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Event Baru
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.events.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul event, lokasi, panitia..."
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#10172B] text-white hover:bg-slate-800 transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.events.index') }}" class="py-2 px-3 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Event Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Event</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Waktu & Tempat</th>
                        <th class="px-6 py-4 text-center">Tiket Terbit</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($events as $event)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#7867F5] flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ substr($event->title, 0, 2) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-[#7867F5] line-clamp-1">
                                            {{ $event->title }}
                                        </a>
                                        <p class="text-[11px] text-slate-400">Penyelenggara: {{ $event->organizer_name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700">
                                {{ $event->category->name }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $event->start_date->translatedFormat('d M Y, H:i') }}</p>
                                <p class="text-[11px] text-slate-400">{{ $event->location_name }} ({{ ucfirst($event->location_type) }})</p>
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-slate-900">
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 font-mono">
                                    {{ $event->tickets_count }} Tiket
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                    {{ $event->status === 'published' ? 'bg-emerald-100 text-emerald-700' : ($event->status === 'draft' ? 'bg-slate-100 text-slate-600' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $event->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.events.participants', $event->id) }}" class="p-1.5 rounded-lg bg-teal-50 text-teal-700 hover:bg-teal-100 transition-colors" title="Daftar Peserta">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </a>
                                    <a href="{{ route('admin.events.edit', $event->id) }}" class="p-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition-colors" title="Edit Event">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $event->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer" title="Hapus Event">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                Tidak ada data event yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $events->links() }}
    </div>
</div>
@endsection
