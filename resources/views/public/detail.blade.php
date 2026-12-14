@extends('layouts.app')

@section('title', $event->title . ' — EventKampus UINSI')

@section('content')
<div class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-slate-900">Beranda</a>
        <span>/</span>
        <a href="{{ route('events.explore') }}" class="hover:text-slate-900">Event</a>
        <span>/</span>
        <a href="{{ route('events.explore', ['category' => $event->category->slug]) }}" class="hover:text-slate-900">{{ $event->category->name }}</a>
        <span>/</span>
        <span class="text-slate-900 font-medium truncate max-w-xs">{{ $event->title }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Details (Left 2 columns) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Event Hero / Poster Card -->
            <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs">
                @if ($event->poster)
                    <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->title }}" class="w-full h-80 object-cover">
                @else
                    <div class="relative h-64 overflow-hidden sm:h-80">
                        <x-event-cover :event="$event" />
                        <div class="absolute inset-0 z-10 flex flex-col justify-between p-8">
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#7867F5] text-white">
                                    {{ $event->category->name }}
                                </span>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-xs">
                                    {{ ucfirst($event->location_type) }}
                                </span>
                            </div>

                            <div>
                                <span class="text-xs font-bold tracking-wider text-[#22BFA3] uppercase block mb-1">Kegiatan Resmi Kampus</span>
                                <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">{{ $event->title }}</h1>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="p-6 sm:p-8 space-y-6">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-bold bg-[#7867F5]/10 text-[#7867F5]">
                                {{ $event->category->name }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-700">
                                {{ ucfirst($event->location_type) }}
                            </span>
                            @if ($event->is_featured)
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-100 text-amber-700">
                                    Featured
                                </span>
                            @endif
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $event->title }}</h2>
                    </div>

                    <!-- Meta Information Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 rounded-2xl bg-[#F4F5FA] border border-slate-200/60 text-xs">
                        <!-- Date & Time -->
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-slate-400 font-medium">Tanggal & Waktu</p>
                                <p class="font-bold text-slate-900 mt-0.5">{{ $event->start_date->translatedFormat('l, d F Y') }}</p>
                                <p class="text-slate-600">{{ $event->start_date->translatedFormat('H:i') }} - {{ $event->end_date->translatedFormat('H:i') }} WITA</p>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-slate-400 font-medium">Tempat / Lokasi</p>
                                <p class="font-bold text-slate-900 mt-0.5">{{ $event->location_name }}</p>
                                @if ($event->location_address)
                                    <p class="text-slate-600 text-[11px] mt-0.5">{{ $event->location_address }}</p>
                                @endif
                                @if ($event->maps_url)
                                    <a href="{{ $event->maps_url }}" target="_blank" class="text-[#7867F5] font-semibold hover:underline inline-block mt-1">Buka Google Maps &rarr;</a>
                                @endif
                            </div>
                        </div>

                        <!-- Organizer -->
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <p class="text-slate-400 font-medium">Penyelenggara</p>
                                <p class="font-bold text-slate-900 mt-0.5">{{ $event->organizer_name }}</p>
                                @if ($event->organizer_contact)
                                    <p class="text-slate-600 text-[11px]">{{ $event->organizer_contact }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Registration Deadline -->
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-slate-400 font-medium">Batas Pendaftaran</p>
                                <p class="font-bold text-slate-900 mt-0.5">
                                    {{ $event->registration_end ? $event->registration_end->translatedFormat('d F Y, H:i') . ' WITA' : 'Hingga Kuota Habis' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Description Section -->
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <h3 class="text-lg font-bold text-slate-900">Deskripsi Lengkap Kegiatan</h3>
                        <div class="prose max-w-none text-slate-600 text-sm leading-relaxed whitespace-pre-line">
                            {{ $event->description }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Ticket Selection & Registration Card -->
        <div class="space-y-6">
            <div class="bg-white rounded-[1.75rem] border border-slate-200/80 p-6 sm:p-8 shadow-xl shadow-slate-900/[0.05] sticky top-24">
                <div class="mb-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6755e3]">Amankan tempatmu</p>
                    <h3 class="mt-2 text-xl font-extrabold tracking-tight text-slate-950">Pilih tiket event</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Pilih kategori tiket yang paling sesuai untukmu.</p>
                </div>

                @if ($userAlreadyRegistered)
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-emerald-900">Anda Sudah Terdaftar!</p>
                            <p class="text-xs text-emerald-700 mt-0.5">Pesanan Anda telah tercatat dengan nomor: <strong>{{ $userAlreadyRegistered->order_number }}</strong></p>
                        </div>
                        @if ($userAlreadyRegistered->tickets->isNotEmpty())
                            <a href="{{ route('student.tickets.show', $userAlreadyRegistered->tickets->first()->ticket_code) }}" class="inline-block w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-[#10172B] text-white hover:bg-[#7867F5] transition-colors">
                                Lihat Tiket Digital Ber-QR Code &rarr;
                            </a>
                        @else
                            <a href="{{ route('student.orders.show', $userAlreadyRegistered->id) }}" class="inline-block w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-[#7867F5] text-white hover:bg-[#6755e3] transition-colors">
                                Selesaikan Pembayaran &rarr;
                            </a>
                        @endif
                    </div>
                @elseif (!$event->isRegistrationOpen())
                    <div class="p-4 rounded-2xl bg-slate-100 text-center text-slate-600 space-y-2">
                        <p class="font-bold text-sm">Pendaftaran Ditutup</p>
                        <p class="text-xs">Event ini belum membuka pendaftaran atau batas waktu pendaftaran telah berakhir.</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('events.order', $event->slug) }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">

                        <div class="space-y-3">
                            @foreach ($event->ticketTypes as $index => $tt)
                                <div class="p-4 rounded-2xl border {{ $tt->remaining_quota > 0 ? 'border-slate-200 hover:border-[#7867F5] hover:shadow-sm' : 'border-slate-100 bg-slate-50 opacity-60' }} transition-all duration-200">
                                    <div class="flex items-start justify-between gap-2 mb-2">
                                        <div>
                                            <h4 class="font-bold text-sm text-slate-900">{{ $tt->name }}</h4>
                                            @if ($tt->description)
                                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $tt->description }}</p>
                                            @endif
                                        </div>
                                        <span class="font-extrabold text-sm {{ $tt->isFree() ? 'text-[#22BFA3]' : 'text-slate-900' }} shrink-0">
                                            {{ $tt->formatted_price }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-100">
                                        <span class="text-slate-500 text-[11px]">
                                            Sisa: <strong class="{{ $tt->remaining_quota > 5 ? 'text-slate-700' : 'text-rose-600' }}">{{ $tt->remaining_quota }}</strong> / {{ $tt->quota }}
                                        </span>

                                        @if ($tt->remaining_quota > 0)
                                            <div class="flex items-center gap-2">
                                                <label class="text-[11px] text-slate-500 font-medium">Jumlah:</label>
                                                <select name="tickets[{{ $tt->id }}]" class="px-2 py-1 rounded-lg border border-slate-200 text-xs font-bold text-slate-900 bg-white">
                                                    @for ($i = 0; $i <= min($tt->max_tickets_per_order, $tt->remaining_quota); $i++)
                                                        <option value="{{ $i }}" {{ $index === 0 && $i === 1 ? 'selected' : '' }}>{{ $i }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                        @else
                                            <span class="text-[11px] font-bold text-rose-500 uppercase">Habis</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div>
                            <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Pendaftaran (Opsional)</label>
                            <textarea id="notes" name="notes" rows="2" placeholder="Contoh: Perlu sertifikat cetak jika tersedia"
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-hidden text-slate-900 placeholder:text-slate-400"></textarea>
                        </div>

                        @auth
                            <button type="submit" class="w-full py-3.5 px-4 rounded-xl text-sm font-bold bg-[#10172B] hover:bg-[#7867F5] text-white shadow-lg shadow-slate-900/10 transition-colors cursor-pointer">
                                Lanjutkan pendaftaran <span aria-hidden="true">→</span>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="block text-center w-full py-3.5 px-4 rounded-xl text-xs font-extrabold uppercase tracking-wider bg-[#10172B] hover:bg-slate-800 text-white shadow-md transition-colors">
                                Masuk untuk Mendaftar Event
                            </a>
                        @endauth
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
