@props(['event'])

@if ($event->poster)
    <img
        src="{{ asset('storage/' . $event->poster) }}"
        alt="Poster {{ $event->title }}"
        loading="lazy"
        class="absolute inset-0 z-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
    >
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-slate-950/70 via-slate-950/10 to-slate-950/20"></div>
@else
    @php
        $eventCovers = [
            'lomba-karya-tulis-ilmiah-uinsi-2026' => 'photo-1455390582262-044cdead277a',
            'business-plan-competition-wirausaha-muda-2026' => 'photo-1556761175-b413da4baf72',
            'liga-futsal-antar-fakultas-uinsi-2026' => 'photo-1574629810360-7efbbe195018',
            'uinsi-esports-championship-mobile-legends-2026' => 'photo-1542751371-adc38448a05e',
            'uinsi-career-internship-fair-2026' => 'photo-1521737711867-e3b97375f902',
            'expo-inovasi-kewirausahaan-mahasiswa-2026' => 'photo-1497366754035-f200968a6e72',
        ];
        $fallbackCovers = [
            'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=85',
        ];
        $eventCover = $eventCovers[$event->slug] ?? null;
        $fallbackCover = $eventCover
            ? "https://images.unsplash.com/{$eventCover}?auto=format&fit=crop&w=1200&q=85"
            : $fallbackCovers[$event->id % count($fallbackCovers)];
    @endphp
    <img
        src="{{ $fallbackCover }}"
        alt="Foto kegiatan: {{ $event->title }}"
        loading="lazy"
        class="absolute inset-0 z-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
    >
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-slate-950/70 via-slate-950/10 to-slate-950/20"></div>
@endif
