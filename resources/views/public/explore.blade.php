@extends('layouts.app')

@section('title', 'Jelajah Event Kampus — EventKampus UINSI Samarinda')

@section('content')
<div class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-10 max-w-3xl" data-aos="fade-up">
        <div class="mb-3 inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#6755e3]">
            <span class="h-px w-7 bg-[#7867F5]"></span>
            Kalender pengalaman kampus
        </div>
        <h1 class="text-3xl font-extrabold tracking-[-0.04em] text-slate-950 sm:text-5xl">Temukan event yang terasa pas untukmu.</h1>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500 sm:text-base">Cari kegiatan, temui komunitas baru, dan temukan pengalaman berikutnya di UINSI Samarinda.</p>
    </div>

    <!-- Filter & Search Bar -->
    <div class="mb-10 rounded-[1.75rem] border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7" data-aos="fade-up" data-aos-delay="80">
        <div class="mb-5">
            <h2 class="text-sm font-bold text-slate-900">Saring pilihanmu</h2>
            <p class="mt-1 text-xs text-slate-500">Gabungkan kata kunci dan filter untuk menemukan event yang tepat.</p>
        </div>
        <form method="GET" action="{{ route('events.explore') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pencarian Kata Kunci</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul event, lokasi, atau panitia..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-xs outline-hidden text-slate-900 placeholder:text-slate-400">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <!-- Category Filter -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="category" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-xs outline-hidden text-slate-900 bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Type Filter -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tipe Biaya</label>
                    <select name="price_type" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-xs outline-hidden text-slate-900 bg-white">
                        <option value="">Semua Tiket</option>
                        <option value="free" {{ request('price_type') == 'free' ? 'selected' : '' }}>Tiket Gratis (Free)</option>
                        <option value="paid" {{ request('price_type') == 'paid' ? 'selected' : '' }}>Tiket Berbayar</option>
                    </select>
                </div>
            </div>

            <!-- Second row filters -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
                <!-- Location Type -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Format Pelaksanaan</label>
                    <select name="location_type" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-xs outline-hidden text-slate-900 bg-white">
                        <option value="">Semua Format</option>
                        <option value="offline" {{ request('location_type') == 'offline' ? 'selected' : '' }}>Offline (Tatap Muka)</option>
                        <option value="online" {{ request('location_type') == 'online' ? 'selected' : '' }}>Online (Virtual)</option>
                        <option value="hybrid" {{ request('location_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                    </select>
                </div>

                <!-- Sorting -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Urutan Tampilan</label>
                    <select name="sort" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-xs outline-hidden text-slate-900 bg-white">
                        <option value="upcoming" {{ request('sort') == 'upcoming' ? 'selected' : '' }}>Jadwal Terdekat</option>
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Event Terbaru Ditambahkan</option>
                        <option value="alphabetical" {{ request('sort') == 'alphabetical' ? 'selected' : '' }}>Abjad Judul (A-Z)</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold bg-[#10172B] hover:bg-[#7867F5] text-white shadow-xs transition-colors cursor-pointer">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('events.explore') }}" class="py-2.5 px-4 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Events Grid -->
    @if ($events->isEmpty())
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-base font-bold text-slate-900">Tidak ada event yang ditemukan</h3>
            <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian atau ubah kriteria filter Anda.</p>
            <a href="{{ route('events.explore') }}" class="inline-block mt-4 px-4 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white">Reset Semua Filter</a>
        </div>
    @else
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Pilihan untukmu</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">Event mendatang</h2>
            </div>
            <p class="text-xs font-medium text-slate-500"><span class="font-bold text-slate-900">{{ $events->total() }}</span> event ditemukan</p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($events as $event)
                <div class="group flex flex-col justify-between overflow-hidden rounded-[1.75rem] border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl motion-reduce:transition-none" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                    <!-- Event Banner / Card Top -->
                    <div class="relative h-52 bg-gradient-to-tr from-[#10172B] to-[#18223C] p-5 flex flex-col justify-between">
                        <x-event-cover :event="$event" />
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#7867F5] text-white">
                                {{ $event->category->name }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-white/20 text-white backdrop-blur-xs">
                                {{ ucfirst($event->location_type) }}
                            </span>
                        </div>

                        <div class="relative z-10">
                            <span class="text-xs font-semibold text-[#22BFA3] flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $event->start_date->translatedFormat('d M Y, H:i') }} WITA
                            </span>
                        </div>
                    </div>

                    <!-- Event Content -->
                    <div class="flex flex-1 flex-col justify-between gap-4 p-6">
                        <div>
                            <h3 class="font-bold text-base text-slate-900 group-hover:text-[#7867F5] transition-colors leading-snug line-clamp-2">
                                <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 line-clamp-2 mt-2 leading-relaxed">
                                {{ $event->short_description ?? Str::limit($event->description, 90) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-1.5 text-[11px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <span class="truncate">{{ $event->location_name }}</span>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold">Tiket</span>
                                <span class="font-bold text-xs {{ $event->isFree() ? 'text-[#22BFA3]' : 'text-slate-900' }}">
                                    {{ $event->isFree() ? 'Gratis (Mahasiswa)' : 'Rp ' . number_format($event->lowestPrice(), 0, ',', '.') }}
                                </span>
                            </div>
                            <a href="{{ route('events.show', $event->slug) }}" class="inline-flex items-center gap-2 rounded-xl bg-[#10172B] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#7867F5]">
                                Lihat detail <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $events->links() }}
        </div>
    @endif
</div>
@endsection
