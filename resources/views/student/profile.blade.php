@extends('layouts.app')

@section('title', 'Profil Mahasiswa — EventKampus UINSI')

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Profil Mahasiswa</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola data informasi identitas dan keamanan akun mahasiswa Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Student Badge Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs text-center flex flex-col items-center">
            <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-[#7867F5] to-[#22BFA3] text-white flex items-center justify-center font-bold text-3xl shadow-lg shadow-[#7867F5]/20 mb-4">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <h3 class="font-extrabold text-lg text-slate-900">{{ $user->name }}</h3>
            <p class="font-mono text-xs font-bold text-[#7867F5] mt-0.5">NIM: {{ $user->nim ?? '-' }}</p>

            <div class="mt-4 pt-4 border-t border-slate-100 w-full space-y-2 text-xs text-slate-600 text-left">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Fakultas</span>
                    <span class="font-semibold text-slate-800">{{ $user->faculty ?? 'UINSI Samarinda' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Program Studi</span>
                    <span class="font-semibold text-slate-800">{{ $user->study_program ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Status Verifikasi</span>
                    <span class="inline-flex items-center gap-1 font-bold text-[#22BFA3]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Mahasiswa Terverifikasi
                    </span>
                </div>
            </div>
        </div>

        <!-- Update Form -->
        <div class="md:col-span-2 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-6">Perbarui Informasi Akun</h3>

            <form method="POST" action="{{ route('student.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIM (Terkunci)</label>
                        <input type="text" value="{{ $user->nim }}" disabled
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-xs text-slate-500 font-mono cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email (Terkunci)</label>
                        <input type="email" value="{{ $user->email }}" disabled
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-xs text-slate-500 cursor-not-allowed">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor Telepon</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Fakultas</label>
                        <input type="text" name="faculty" value="{{ old('faculty', $user->faculty) }}" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Program Studi</label>
                    <input type="text" name="study_program" value="{{ old('study_program', $user->study_program) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-4">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ubah Kata Sandi (Opsional)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" placeholder="••••••••"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Kata Sandi Baru</label>
                            <input type="password" name="new_password" placeholder="••••••••"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 outline-hidden">
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold bg-[#10172B] hover:bg-[#7867F5] text-white transition-colors cursor-pointer">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
