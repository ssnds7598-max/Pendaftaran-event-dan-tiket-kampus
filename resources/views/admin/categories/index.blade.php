@extends('layouts.admin')

@section('title', 'Kategori Event — Admin EventKampus UINSI')
@section('page_title', 'Kelola Kategori Event')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Add Category Form (1 Col) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs h-fit">
        <h3 class="text-base font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Tambah Kategori Baru</h3>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kategori *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Diskusi Ilmiah"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Icon Identifier (Opsional)</label>
                <input type="text" name="icon" value="{{ old('icon', 'tag') }}" placeholder="tag, academic-cap, trophy..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Jelaskan jenis kegiatan dalam kategori ini..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-[#7867F5] hover:bg-[#6755e3] text-white shadow-md shadow-[#7867F5]/25 transition-all cursor-pointer">
                + Simpan Kategori Baru
            </button>
        </form>
    </div>

    <!-- Category Table (2 Cols) -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Daftar Kategori Aktif</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kategori yang digunakan untuk mengelompokkan event kampus UINSI.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Slug</th>
                            <th class="px-6 py-4 text-center">Jumlah Event</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $cat)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900">{{ $cat->name }}</p>
                                    <p class="text-[11px] text-slate-400 line-clamp-1">{{ $cat->description }}</p>
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-500">
                                    {{ $cat->slug }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-slate-900">
                                    <span class="px-2.5 py-1 rounded-full bg-slate-100 font-mono">
                                        {{ $cat->events_count }} Event
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
