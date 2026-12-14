@extends('layouts.admin')

@section('title', 'Edit Event: ' . $event->title . ' — Admin EventKampus UINSI')
@section('page_title', 'Edit Event Kampus')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
            &larr; Kembali ke Daftar Event
        </a>
    </div>

    <form method="POST" action="{{ route('admin.events.update', $event->id) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Card 1: Informasi Utama -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100">1. Informasi Utama Kegiatan</h3>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Event *</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori Kegiatan *</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $event->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Format Kegiatan *</label>
                    <select name="location_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                        <option value="offline" {{ old('location_type', $event->location_type) == 'offline' ? 'selected' : '' }}>Offline (Tatap Muka di Kampus)</option>
                        <option value="online" {{ old('location_type', $event->location_type) == 'online' ? 'selected' : '' }}>Online (Virtual Meeting / Zoom)</option>
                        <option value="hybrid" {{ old('location_type', $event->location_type) == 'hybrid' ? 'selected' : '' }}>Hybrid (Offline & Online)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat (Ringkasan)</label>
                <input type="text" name="short_description" value="{{ old('short_description', $event->short_description) }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Lengkap Kegiatan *</label>
                <textarea name="description" rows="5" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">{{ old('description', $event->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ganti Poster Event (Opsional, Max 4MB)</label>
                <input type="file" name="poster" accept="image/*" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs text-slate-600">
                @if ($event->poster)
                    <p class="text-[11px] text-slate-400 mt-1">Poster saat ini: <a href="{{ asset('storage/' . $event->poster) }}" target="_blank" class="text-[#7867F5] underline">Lihat Poster</a></p>
                @endif
            </div>
        </div>

        <!-- Card 2: Waktu, Lokasi & Penyelenggara -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100">2. Waktu, Lokasi & Penyelenggara</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Waktu Mulai Event *</label>
                    <input type="datetime-local" name="start_date" value="{{ old('start_date', $event->start_date ? $event->start_date->format('Y-m-d\TH:i') : '') }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Waktu Selesai Event *</label>
                    <input type="datetime-local" name="end_date" value="{{ old('end_date', $event->end_date ? $event->end_date->format('Y-m-d\TH:i') : '') }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Tempat / Venue *</label>
                    <input type="text" name="location_name" value="{{ old('location_name', $event->location_name) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Link Google Maps (Opsional)</label>
                    <input type="url" name="maps_url" value="{{ old('maps_url', $event->maps_url) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Penyelenggara *</label>
                    <input type="text" name="organizer_name" value="{{ old('organizer_name', $event->organizer_name) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kontak Penyelenggara</label>
                    <input type="text" name="organizer_contact" value="{{ old('organizer_contact', $event->organizer_contact) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Publikasi *</label>
                    <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                        <option value="published" {{ old('status', $event->status) == 'published' ? 'selected' : '' }}>Published (Dapat Dilihat & Didaftarkan)</option>
                        <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>Draft (Hanya Admin)</option>
                        <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                        <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                    </select>
                </div>
                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $event->is_featured) ? 'checked' : '' }} class="rounded-md border-slate-300 text-[#7867F5]">
                        <span>Tampilkan sebagai Sorotan Utama (Featured)</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Card 3: Jenis Tiket Terdaftar -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100">3. Jenis Tiket Event Ini</h3>

            <div class="space-y-4">
                @foreach ($event->ticketTypes as $idx => $tt)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                        <input type="hidden" name="ticket_types[{{ $idx }}][id]" value="{{ $tt->id }}">

                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Tiket</label>
                            <input type="text" name="ticket_types[{{ $idx }}][name]" value="{{ $tt->name }}" required
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 outline-hidden">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Harga (Rp)</label>
                            <input type="number" name="ticket_types[{{ $idx }}][price]" value="{{ $tt->price }}" required min="0"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 outline-hidden">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Kuota (Sisa: {{ $tt->remaining_quota }})</label>
                            <input type="number" name="ticket_types[{{ $idx }}][quota]" value="{{ $tt->quota }}" required min="1"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 outline-hidden">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Maks/Order</label>
                            <input type="number" name="ticket_types[{{ $idx }}][max_tickets_per_order]" value="{{ $tt->max_tickets_per_order }}" min="1" max="10"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 outline-hidden">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.events.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-slate-200 hover:bg-slate-300 text-slate-700 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold bg-[#7867F5] hover:bg-[#6755e3] text-white shadow-md shadow-[#7867F5]/25 transition-all cursor-pointer">
                Simpan Perubahan Event
            </button>
        </div>
    </form>
</div>
@endsection
