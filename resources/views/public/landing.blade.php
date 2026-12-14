@extends('layouts.app')

@section('title', 'EventKampus — Your Campus. Your Events. Your Moments. | UINSI Samarinda')

@section('content')
<section class="relative isolate overflow-hidden bg-[#0a0f1d] text-[#f8f6f1]">
    <div class="pointer-events-none absolute -right-40 -top-40 h-[34rem] w-[34rem] rounded-full bg-[#22BFA3]/[0.12] blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-48 left-0 h-[30rem] w-[30rem] rounded-full bg-[#7867F5]/[0.16] blur-3xl"></div>
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,rgba(248,246,241,0.12)_1px,transparent_0)] bg-[size:36px_36px] opacity-20"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 md:py-20 lg:grid-cols-[0.95fr_1.05fr] lg:gap-16 lg:px-8 lg:py-24">
        <div data-aos="fade-right">
            <div class="inline-flex items-center gap-2 rounded-full border border-[#7ce2d0]/20 bg-white/[0.06] px-3.5 py-2 text-[10px] font-bold tracking-[0.16em] text-[#7ce2d0] shadow-sm backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#22BFA3]/50 motion-reduce:animate-none"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-[#22BFA3]"></span>
                </span>
                EVENTKAMPUS · UINSI SAMARINDA
            </div>

            <h1 class="mt-7 max-w-2xl text-4xl font-extrabold leading-[1.02] tracking-[-0.055em] text-[#f8f6f1] sm:text-5xl lg:text-7xl">
                Hidupkan cerita kampusmu
                <span class="mt-1 block font-medium italic text-[#b8adff]">di luar ruang kelas.</span>
            </h1>
            <p class="mt-6 max-w-xl text-sm leading-7 text-slate-300 sm:text-base">
                Temukan kompetisi, kajian, olahraga, expo, dan ruang baru untuk bertemu orang-orang yang menginspirasi.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('events.explore') }}" class="inline-flex items-center justify-center gap-3 rounded-xl bg-[#22BFA3] px-5 py-3.5 text-sm font-bold text-[#0a0f1d] shadow-lg shadow-[#22BFA3]/20 transition hover:bg-[#48d2b8]">
                    Jelajahi semua event
                    <span aria-hidden="true">↗</span>
                </a>
                <a href="{{ route('categories.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.06] px-5 py-3.5 text-sm font-semibold text-slate-200 transition hover:border-white/30 hover:bg-white/10">
                    Lihat kategori
                </a>
            </div>

            <form action="{{ route('events.explore') }}" method="GET" class="mt-8 flex max-w-xl flex-col gap-2 rounded-2xl border border-white/10 bg-white/[0.07] p-2 shadow-2xl shadow-black/20 backdrop-blur-xl sm:flex-row">
                <label class="flex min-w-0 flex-1 items-center gap-3 px-3">
                    <svg class="h-5 w-5 shrink-0 text-[#7ce2d0]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 21-4.35-4.35m1.35-5.65a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"></path></svg>
                    <input type="search" name="search" value="{{ request('search') }}" aria-label="Cari event kampus" placeholder="Cari event, topik, atau penyelenggara" class="min-w-0 flex-1 bg-transparent py-3 text-sm text-white outline-hidden placeholder:text-slate-400">
                </label>
                <button type="submit" aria-label="Cari event" class="inline-flex items-center justify-center rounded-xl bg-[#7867F5] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#6755e3] motion-reduce:transition-none">
                    Cari event
                </button>
            </form>

            <div class="mt-5 flex flex-wrap items-center gap-2 text-xs">
                <span class="mr-1 font-medium text-slate-400">Sedang dicari</span>
                <a href="{{ route('events.explore', ['category' => 'kompetisi-lomba']) }}" class="rounded-full border border-white/10 bg-white/[0.05] px-3 py-1.5 font-medium text-slate-300 transition hover:border-[#7867F5]/50 hover:text-white">Kompetisi</a>
                <a href="{{ route('events.explore', ['category' => 'olahraga-esport']) }}" class="rounded-full border border-white/10 bg-white/[0.05] px-3 py-1.5 font-medium text-slate-300 transition hover:border-[#7867F5]/50 hover:text-white">Olahraga & E-Sport</a>
                <a href="{{ route('events.explore', ['category' => 'expo-job-fair']) }}" class="rounded-full border border-white/10 bg-white/[0.05] px-3 py-1.5 font-medium text-slate-300 transition hover:border-[#7867F5]/50 hover:text-white">Expo & Karier</a>
            </div>

            <div class="mt-10 grid max-w-xl grid-cols-2 gap-4 border-t border-white/10 pt-6 sm:grid-cols-4 sm:gap-3">
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-white">{{ $stats['events_count'] }}</p>
                    <p class="mt-1 text-[11px] font-medium text-slate-400">Event aktif</p>
                </div>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-[#b8adff]">{{ $stats['categories_count'] }}</p>
                    <p class="mt-1 text-[11px] font-medium text-slate-400">Kategori</p>
                </div>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-[#7ce2d0]">{{ $stats['students_count'] }}</p>
                    <p class="mt-1 text-[11px] font-medium text-slate-400">Mahasiswa</p>
                </div>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-white">{{ $stats['tickets_issued'] }}</p>
                    <p class="mt-1 text-[11px] font-medium text-slate-400">Tiket terbit</p>
                </div>
            </div>
        </div>

        @if ($featuredEvents->isNotEmpty())
            @php($spotlightEvent = $featuredEvents->first())
            <div class="relative px-2 pb-5 sm:px-5 lg:px-2" data-aos="fade-left" data-aos-delay="120">
                <div class="group relative h-[440px] overflow-hidden rounded-[2rem] bg-slate-800 shadow-2xl shadow-slate-900/20 sm:h-[560px]">
                    <x-event-cover :event="$spotlightEvent" />
                    <div class="absolute inset-0 z-0 bg-gradient-to-t from-[#10172B]/95 via-[#10172B]/10 to-[#10172B]/10"></div>

                    <div class="absolute inset-x-0 top-0 z-10 flex items-start justify-between gap-3 p-5 sm:p-7">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-[#10172B]/30 px-3.5 py-2 text-[10px] font-bold uppercase tracking-[0.15em] text-white backdrop-blur-md">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#7ce2d0]"></span>
                            Pilihan kampus
                        </span>
                        <span class="max-w-[55%] rounded-full border border-white/20 bg-[#10172B]/30 px-3 py-2 text-right text-[10px] font-semibold text-white backdrop-blur-md">{{ $spotlightEvent->category->name }}</span>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 z-10 p-6 sm:p-9">
                        <p class="text-xs font-semibold tracking-wide text-[#7ce2d0]">{{ $spotlightEvent->start_date->translatedFormat('l, d F Y') }} <span class="text-white/60">·</span> {{ $spotlightEvent->start_date->format('H:i') }} WITA</p>
                        <h2 class="mt-3 max-w-lg text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl">{{ $spotlightEvent->title }}</h2>
                        <p class="mt-3 line-clamp-1 text-xs text-slate-300">{{ $spotlightEvent->location_name }}</p>
                        <a href="{{ route('events.show', $spotlightEvent->slug) }}" class="mt-6 inline-flex items-center gap-3 rounded-xl bg-white px-5 py-3 text-xs font-bold text-[#10172B] transition hover:bg-[#7ce2d0]">
                            Kenali event ini <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>
                <div class="absolute -bottom-1 left-0 rounded-2xl border border-slate-200/80 bg-white px-4 py-3 shadow-xl sm:left-1">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Ruang untuk tumbuh</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-900">Ilmu. Teman. Pengalaman.</p>
                </div>
            </div>
        @else
            <div class="relative min-h-[360px] overflow-hidden rounded-[2rem] bg-[#10172B] p-8 text-white shadow-2xl shadow-slate-900/15 sm:min-h-[440px] sm:p-10" data-aos="fade-left" data-aos-delay="120">
                <div class="pointer-events-none absolute -right-16 -top-16 h-72 w-72 rounded-full bg-[#7867F5]/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-20 h-72 w-72 rounded-full bg-[#22BFA3]/20 blur-3xl"></div>
                <div class="relative flex h-full min-h-[300px] flex-col justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#7ce2d0]">Kampus, dalam banyak cerita</span>
                    <div>
                        <p class="text-sm leading-7 text-slate-300">Belum ada event pilihan saat ini.</p>
                        <h2 class="mt-2 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Temukan komunitas yang membuatmu berkembang.</h2>
                        <a href="{{ route('events.explore') }}" class="mt-6 inline-flex items-center gap-3 rounded-xl bg-white px-5 py-3 text-xs font-bold text-[#10172B] transition hover:bg-[#7ce2d0]">
                            Jelajahi kalender kampus <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Featured Events Section -->
@if ($featuredEvents->isNotEmpty())
<section class="py-16 md:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <div class="mb-2 inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#6755e3]">
                <span class="h-px w-7 bg-[#7867F5]"></span>
                Kurasi kampus
            </div>
            <h2 class="text-2xl font-extrabold tracking-[-0.035em] text-slate-900 sm:text-3xl">Pengalaman yang layak dinantikan</h2>
            <p class="mt-2 text-sm text-slate-500">Temukan ruang belajar dan bertemu dengan komunitas kampus.</p>
        </div>
        <a href="{{ route('events.explore') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#7867F5] hover:text-[#6755e3] transition-colors">
            Lihat Semua Event
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($featuredEvents as $event)
            <div class="group flex flex-col overflow-hidden rounded-[1.75rem] border border-[#e7e2d9] bg-[#fffdf8] shadow-[0_18px_48px_-36px_rgba(16,23,43,0.38)] transition duration-300 hover:-translate-y-1 hover:shadow-xl motion-reduce:transition-none" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <!-- Card Header / Image or Gradient Placeholder -->
                <div class="relative h-56 overflow-hidden bg-gradient-to-br from-[#10172B] to-[#18223C] p-5">
                    <x-event-cover :event="$event" />
                    <div class="absolute inset-x-0 bottom-0 z-0 h-24 bg-gradient-to-t from-slate-950/55 to-transparent"></div>

                    <div class="relative z-10 flex items-center justify-between">
                        <span class="rounded-full border border-white/15 bg-slate-950/30 px-3 py-1.5 text-[10px] font-bold text-white backdrop-blur-md">
                            {{ $event->category->name }}
                        </span>
                        <span class="rounded-full border border-white/15 bg-slate-950/30 px-3 py-1.5 text-[10px] font-semibold text-white backdrop-blur-md">
                            {{ ucfirst($event->location_type) }}
                        </span>
                    </div>

                    <div class="relative z-10">
                        <span class="text-xs font-semibold text-[#22BFA3] flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $event->start_date->translatedFormat('d F Y, H:i') }} WITA
                        </span>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="flex flex-1 flex-col justify-between gap-5 p-6">
                    <div>
                        <h3 class="line-clamp-2 text-lg font-bold leading-snug text-slate-900 transition-colors group-hover:text-[#6755e3]">
                            <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-xs leading-6 text-slate-500">
                            {{ $event->short_description ?? Str::limit($event->description, 100) }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-4 text-xs">
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Tiket</span>
                            <span class="mt-1 block text-sm font-bold {{ $event->isFree() ? 'text-emerald-600' : 'text-slate-900' }}">
                                {{ $event->isFree() ? 'Gratis (Mahasiswa)' : 'Mulai Rp ' . number_format($event->lowestPrice(), 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ route('events.show', $event->slug) }}" class="inline-flex items-center gap-2 rounded-xl bg-[#10172B] px-4 py-2.5 text-xs font-bold text-white transition duration-200 hover:bg-[#6755e3] motion-reduce:transition-none">
                            Detail event <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- Upcoming Events Section -->
<section class="py-12 md:py-20 bg-[#eeece6] border-y border-[#e5e1d8]" data-aos="fade-up">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <div class="inline-flex items-center gap-1.5 text-xs font-bold text-[#22BFA3] uppercase tracking-wider mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#22BFA3]"></span>
                    Jadwal Terdekat
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Event Kampus Mendatang</h2>
                <p class="text-sm text-slate-500 mt-1">Daftarkan diri Anda sebelum kuota tiket terpenuhi.</p>
            </div>
            <a href="{{ route('events.explore') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 hover:text-[#7867F5] transition-colors">
                Jelajah Seluruh Kegiatan &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($upcomingEvents as $event)
                <div class="group bg-[#f8f6f1] rounded-2xl border border-[#e3dfd6] p-5 hover:bg-[#fffdf8] hover:shadow-lg hover:border-slate-300 transition-all duration-200 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                    <div class="relative h-36 rounded-xl overflow-hidden mb-4">
                        <x-event-cover :event="$event" />
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-bold text-[#7867F5] bg-[#7867F5]/10 px-2.5 py-0.5 rounded-md">
                                {{ $event->category->name }}
                            </span>
                            <span class="text-slate-500 font-medium">
                                {{ $event->start_date->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        <h4 class="font-bold text-base text-slate-900 leading-snug line-clamp-2 hover:text-[#7867F5]">
                            <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
                        </h4>

                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <span class="truncate">{{ $event->location_name }}</span>
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-200/60 flex items-center justify-between">
                        <span class="text-xs font-bold {{ $event->isFree() ? 'text-[#22BFA3]' : 'text-slate-900' }}">
                            {{ $event->isFree() ? 'Gratis' : 'Rp ' . number_format($event->lowestPrice(), 0, ',', '.') }}
                        </span>
                        <a href="{{ route('events.show', $event->slug) }}" class="text-xs font-bold text-[#7867F5] hover:underline">
                            Daftar &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Categories Grid Section -->
<section class="py-16 md:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kategori Kegiatan Mahasiswa</h2>
        <p class="text-sm text-slate-500 mt-2">Pilih event sesuai minat akademik, keahlian, dan bakat Anda di UINSI Samarinda.</p>
    </div>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-7">
        @foreach ($categories as $cat)
            <a href="{{ route('events.explore', ['category' => $cat->slug]) }}" class="group flex flex-col items-center rounded-2xl border p-5 text-center transition duration-200 hover:-translate-y-1 hover:shadow-lg motion-reduce:transition-none {{ in_array($cat->slug, ['seni-budaya-keislaman', 'sistem-informasi-teknologi'], true) ? 'border-[#7867F5]/20 bg-[#7867F5]/[0.04]' : 'border-[#e7e2d9] bg-[#fffdf8]' }}">
                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-50 text-[#7867F5] transition-colors group-hover:bg-[#7867F5]/10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h4 class="text-xs font-bold leading-tight text-slate-800 transition-colors group-hover:text-[#6755e3]">{{ $cat->name }}</h4>
                <span class="mt-2 text-[10px] text-slate-400">{{ $cat->events_count }} event</span>
            </a>
        @endforeach
    </div>
</section>

<!-- Feature Showcase Section (Why EventKampus) -->
<section class="py-16 md:py-24 bg-[#10172B] text-white" data-aos="fade-up">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-slate-800/40 border border-slate-700/60 rounded-3xl p-8 hover:bg-slate-800/60 transition-colors">
                <div class="w-12 h-12 rounded-2xl bg-[#7867F5]/20 text-[#7867F5] flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                </div>
                <h3 class="font-bold text-lg text-white mb-2">Tiket Digital Ber-QR Code Unik</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Setiap tiket yang diterbitkan memiliki QR token enkripsi tinggi yang tidak dapat dipalsukan. Cukup tunjukkan layar smartphone saat registrasi ulang di venue.
                </p>
            </div>

            <div class="bg-slate-800/40 border border-slate-700/60 rounded-3xl p-8 hover:bg-slate-800/60 transition-colors">
                <div class="w-12 h-12 rounded-2xl bg-[#22BFA3]/20 text-[#22BFA3] flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="font-bold text-lg text-white mb-2">Verifikasi Instan Anti Double-Claim</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Sistem scanner panitia bekerja dengan database concurrency lock untuk memastikan 1 tiket hanya dapat di-check-in satu kali tanpa risiko pemindaian ganda bersamaan.
                </p>
            </div>

            <div class="bg-slate-800/40 border border-slate-700/60 rounded-3xl p-8 hover:bg-slate-800/60 transition-colors">
                <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <h3 class="font-bold text-lg text-white mb-2">Pembayaran Aman melalui Midtrans</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Pembayaran diproses langsung melalui gateway Midtrans. Tiket diterbitkan otomatis setelah status pembayaran tervalidasi melalui webhook.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
