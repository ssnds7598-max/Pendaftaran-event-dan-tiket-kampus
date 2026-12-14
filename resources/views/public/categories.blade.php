@extends('layouts.app')

@section('title', 'Kategori Event Kampus — EventKampus UINSI')

@section('content')
<div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kategori Kegiatan Mahasiswa UINSI</h1>
        <p class="text-sm text-slate-500 mt-2">Jelajahi berbagai bidang kegiatan kemahasiswaan untuk meningkatkan hard skill, soft skill, dan spiritualitas.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($categories as $cat)
            <div class="bg-white rounded-3xl border border-slate-200/80 p-8 hover:shadow-xl hover:border-[#7867F5]/50 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-[#7867F5]/10 text-[#7867F5] flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-[#7867F5] group-hover:text-white transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-[#7867F5] transition-colors">
                        {{ $cat->name }}
                    </h3>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        {{ $cat->description }}
                    </p>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#22BFA3] bg-[#22BFA3]/10 px-3 py-1 rounded-full">
                        {{ $cat->events_count }} Event Aktif
                    </span>
                    <a href="{{ route('events.explore', ['category' => $cat->slug]) }}" class="text-xs font-bold text-[#7867F5] hover:underline flex items-center gap-1">
                        Lihat Event &rarr;
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
