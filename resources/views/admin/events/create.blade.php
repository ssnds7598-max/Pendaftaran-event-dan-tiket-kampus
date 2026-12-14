@extends('layouts.admin')

@section('title', 'Buat Event Baru — Admin EventKampus UINSI')
@section('page_title', 'Tambah Event Kampus')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
            &larr; Kembali ke Daftar Event
        </a>
    </div>

    <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Card 1: Informasi Utama -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100">1. Informasi Utama Kegiatan</h3>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Event *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Seminar Nasional AI & Masa Depan Pendidikan Islam"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori Kegiatan *</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Format Kegiatan *</label>
                    <select name="location_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                        <option value="offline" {{ old('location_type') == 'offline' ? 'selected' : '' }}>Offline (Tatap Muka di Kampus)</option>
                        <option value="online" {{ old('location_type') == 'online' ? 'selected' : '' }}>Online (Virtual Meeting / Zoom)</option>
                        <option value="hybrid" {{ old('location_type') == 'hybrid' ? 'selected' : '' }}>Hybrid (Offline & Online)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat (Ringkasan)</label>
                <input type="text" name="short_description" value="{{ old('short_description') }}" placeholder="Ringkasan 1-2 kalimat untuk kartu preview"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Lengkap Kegiatan *</label>
                <textarea name="description" rows="5" required placeholder="Tuliskan latar belakang, tujuan, materi pembicara, fasilitas, dan ketentuan peserta..."
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Unggah Poster Event (Opsional, Max 4MB)</label>
                <input type="file" name="poster" accept="image/*" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs text-slate-600">
            </div>
        </div>

        <!-- Card 2: Waktu, Lokasi & Penyelenggara -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100">2. Waktu, Lokasi & Penyelenggara</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Waktu Mulai Event *</label>
                    <input type="datetime-local" name="start_date" value="{{ old('start_date') }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Waktu Selesai Event *</label>
                    <input type="datetime-local" name="end_date" value="{{ old('end_date') }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Tempat / Venue *</label>
                    <input type="text" name="location_name" value="{{ old('location_name') }}" required placeholder="Contoh: Auditorium 22 Dzulhijjah Kampus 2"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Link Google Maps (Opsional)</label>
                    <input type="url" name="maps_url" value="{{ old('maps_url') }}" placeholder="https://maps.google.com/..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Penyelenggara / UKM / Panitia *</label>
                    <input type="text" name="organizer_name" value="{{ old('organizer_name') }}" required placeholder="Contoh: DEMA UINSI / HMPS"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kontak Penyelenggara (Email / Telepon)</label>
                    <input type="text" name="organizer_contact" value="{{ old('organizer_contact') }}" placeholder="Contoh: 0812-3456-7890 / dema@uinsi.ac.id"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Publikasi *</label>
                    <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published (Dapat Dilihat & Didaftarkan)</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Hanya Admin)</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                    </select>
                </div>
                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded-md border-slate-300 text-[#7867F5]">
                        <span>Tampilkan sebagai Sorotan Utama (Featured)</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Card 3: Manajemen Jenis Tiket (Alpine.js dynamic repeater) -->
        <div x-data="{
            tickets: [
                { name: 'Tiket Mahasiswa (Free Pass)', price: 0, quota: 100, max: 1 }
            ],
            addTicket() {
                this.tickets.push({ name: '', price: 0, quota: 50, max: 1 });
            },
            removeTicket(index) {
                if (this.tickets.length > 1) {
                    this.tickets.splice(index, 1);
                }
            }
        }" class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">3. Konfigurasi Jenis Tiket & Kuota</h3>
                    <p class="text-xs text-slate-500">Buat jenis tiket gratis (Rp 0) atau tiket berbayar.</p>
                </div>
                <button type="button" @click="addTicket()" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition-colors cursor-pointer">
                    + Tambah Jenis Tiket
                </button>
            </div>

            <div class="space-y-4">
                <template x-for="(ticket, idx) in tickets" :key="idx">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Jenis Tiket *</label>
                            <input type="text" :name="'ticket_types[' + idx + '][name]'" x-model="ticket.name" required placeholder="Contoh: Free Pass Mahasiswa"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 outline-hidden">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Harga (Rp) *</label>
                            <input type="number" :name="'ticket_types[' + idx + '][price]'" x-model="ticket.price" required min="0" placeholder="0"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 outline-hidden">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Total Kuota *</label>
                            <input type="number" :name="'ticket_types[' + idx + '][quota]'" x-model="ticket.quota" required min="1" placeholder="100"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 outline-hidden">
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="flex-1">
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Maks/Order</label>
                                <input type="number" :name="'ticket_types[' + idx + '][max_tickets_per_order]'" x-model="ticket.max" min="1" max="10"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 outline-hidden">
                            </div>
                            <button type="button" @click="removeTicket(idx)" class="p-2 text-rose-500 hover:text-rose-700 cursor-pointer" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.events.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-slate-200 hover:bg-slate-300 text-slate-700 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold bg-[#7867F5] hover:bg-[#6755e3] text-white shadow-md shadow-[#7867F5]/25 transition-all cursor-pointer">
                Simpan & Terbitkan Event
            </button>
        </div>
    </form>
</div>
@endsection
