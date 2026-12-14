@extends('layouts.app')

@section('title', 'Pendaftaran Akun Mahasiswa — EventKampus UINSI')

@section('content')
<div class="py-12 md:py-16 flex items-center justify-center px-4">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 p-8 md:p-12 relative overflow-hidden">
            <!-- Decorative gradient accent -->
            <div class="absolute -top-12 -right-12 w-48 h-48 bg-gradient-to-bl from-[#7867F5]/20 to-[#22BFA3]/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="text-center mb-8">
                <div class="inline-flex w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#7867F5] to-[#22BFA3] items-center justify-center text-white mb-4 shadow-lg shadow-[#7867F5]/20">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-extrabold text-[#10172B] tracking-tight">Registrasi Mahasiswa UINSI</h2>
                <p class="text-xs text-slate-500 mt-1">Daftarkan akun resmi mahasiswa untuk memesan tiket dan mengikuti event kampus.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm outline-hidden text-slate-900 placeholder:text-slate-400"
                            placeholder="Contoh: Muhammad Ihsan">
                    </div>

                    <!-- NIM -->
                    <div>
                        <label for="nim" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIM Mahasiswa *</label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm outline-hidden text-slate-900 placeholder:text-slate-400"
                            placeholder="Contoh: 2111102431005">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm outline-hidden text-slate-900 placeholder:text-slate-400"
                            placeholder="nama@mhs.uinsi.ac.id">
                    </div>

                    <!-- No HP -->
                    <div>
                        <label for="phone_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Telepon *</label>
                        <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm outline-hidden text-slate-900 placeholder:text-slate-400"
                            placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Fakultas -->
                    <div>
                        <label for="faculty" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Fakultas *</label>
                        <select id="faculty" name="faculty" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm outline-hidden text-slate-900 bg-white">
                            <option value="">-- Pilih Fakultas --</option>
                            <option value="Fakultas Tarbiyah dan Ilmu Keguruan (FTIK)" {{ old('faculty') == 'Fakultas Tarbiyah dan Ilmu Keguruan (FTIK)' ? 'selected' : '' }}>Fakultas Tarbiyah dan Ilmu Keguruan (FTIK)</option>
                            <option value="Fakultas Ekonomi dan Bisnis Islam (FEBI)" {{ old('faculty') == 'Fakultas Ekonomi dan Bisnis Islam (FEBI)' ? 'selected' : '' }}>Fakultas Ekonomi dan Bisnis Islam (FEBI)</option>
                            <option value="Fakultas Ushuluddin, Adab, dan Dakwah (FUAD)" {{ old('faculty') == 'Fakultas Ushuluddin, Adab, dan Dakwah (FUAD)' ? 'selected' : '' }}>Fakultas Ushuluddin, Adab, dan Dakwah (FUAD)</option>
                            <option value="Fakultas Syariah (FASYA)" {{ old('faculty') == 'Fakultas Syariah (FASYA)' ? 'selected' : '' }}>Fakultas Syariah (FASYA)</option>
                            <option value="Pascasarjana UINSI" {{ old('faculty') == 'Pascasarjana UINSI' ? 'selected' : '' }}>Pascasarjana UINSI</option>
                        </select>
                    </div>

                    <!-- Program Studi -->
                    <div>
                        <label for="study_program" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Program Studi *</label>
                        <input type="text" id="study_program" name="study_program" value="{{ old('study_program') }}" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm outline-hidden text-slate-900 placeholder:text-slate-400"
                            placeholder="Contoh: Pendidikan Agama Islam">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi (Min. 8 Karakter) *</label>
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm outline-hidden text-slate-900 placeholder:text-slate-400"
                            placeholder="••••••••">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Konfirmasi Kata Sandi *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm outline-hidden text-slate-900 placeholder:text-slate-400"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl text-sm font-bold bg-gradient-to-r from-[#7867F5] to-[#22BFA3] hover:opacity-95 text-white shadow-lg shadow-[#7867F5]/25 hover:scale-[1.01] active:scale-100 transition-all cursor-pointer">
                        Daftar Sebagai Mahasiswa UINSI
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-xs text-slate-500 border-t border-slate-100 pt-6">
                Sudah memiliki akun mahasiswa?
                <a href="{{ route('login') }}" class="font-bold text-[#7867F5] hover:underline ml-1">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
