@extends('layouts.admin')

@section('title', 'Manajemen Pengguna & Verifikasi — Admin EventKampus UINSI')
@section('page_title', 'Pengguna Mahasiswa & Administrator')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Data Pengguna & Mahasiswa UINSI</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun, status verifikasi NIM mahasiswa, dan hak akses.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, NIM, fakultas..."
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
            </div>
            <div>
                <select name="role" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 bg-white outline-hidden">
                    <option value="">Semua Peran</option>
                    <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>Mahasiswa</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#10172B] text-white">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="py-2 px-3 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600">Reset</a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Pengguna</th>
                        <th class="px-6 py-4">NIM</th>
                        <th class="px-6 py-4">Peran (Role)</th>
                        <th class="px-6 py-4">Fakultas / Unit</th>
                        <th class="px-6 py-4 text-center">Tiket</th>
                        <th class="px-6 py-4">Status Verifikasi</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $u)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $u->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $u->email }}</p>
                            </td>
                            <td class="px-6 py-4 font-mono font-bold text-[#7867F5]">
                                {{ $u->nim ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $u->role === 'admin' ? 'bg-purple-100 text-[#7867F5]' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-800 font-medium">{{ $u->faculty ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $u->study_program ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-slate-900">
                                {{ $u->tickets_count }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold
                                    {{ $u->is_verified ? 'bg-teal-100 text-[#22BFA3]' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $u->is_verified ? '✓ Terverifikasi' : 'Belum Verifikasi' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if (!$u->isAdmin())
                                    <form method="POST" action="{{ route('admin.users.toggle-verify', $u->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 rounded-lg text-xs font-semibold {{ $u->is_verified ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-teal-50 text-teal-700 hover:bg-teal-100' }} transition-colors cursor-pointer">
                                            {{ $u->is_verified ? 'Nonaktifkan' : 'Verifikasi NIM' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                Tidak ada data pengguna yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $users->links() }}
    </div>
</div>
@endsection
