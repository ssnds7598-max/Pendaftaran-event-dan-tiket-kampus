@extends('layouts.app')

@section('title', 'Masuk ke Akun — EventKampus UINSI')

@section('content')
<div class="py-12 md:py-20 flex items-center justify-center px-4">
    <div class="max-w-md w-full">
        <!-- Card Container -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 p-8 md:p-10 relative overflow-hidden">
            <!-- Decorative gradient accent -->
            <div class="absolute -top-12 -right-12 w-36 h-36 bg-gradient-to-bl from-[#7867F5]/20 to-[#22BFA3]/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="text-center mb-8">
                <div class="inline-flex w-14 h-14 rounded-2xl bg-[#10172B] items-center justify-center text-[#22BFA3] mb-4 shadow-lg shadow-[#10172B]/10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-extrabold text-[#10172B] tracking-tight">Selamat Datang Kembali</h2>
                <p class="text-xs text-slate-500 mt-1">Masuk untuk mengakses tiket digital dan event kampus UINSI.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm transition-all outline-hidden text-slate-900 placeholder:text-slate-400"
                        placeholder="nama@mhs.uinsi.ac.id">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#7867F5] focus:ring-4 focus:ring-[#7867F5]/10 text-sm transition-all outline-hidden text-slate-900 placeholder:text-slate-400"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                        <input type="checkbox" name="remember" class="rounded-md border-slate-300 text-[#7867F5] focus:ring-[#7867F5]">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 px-4 rounded-xl text-sm font-bold bg-[#10172B] hover:bg-slate-800 text-white shadow-lg shadow-[#10172B]/20 hover:scale-[1.01] active:scale-100 transition-all cursor-pointer">
                    Masuk ke Akun
                </button>
            </form>

            <!-- Quick Demo Credentials Selector for Testing -->
            <div class="mt-8 pt-6 border-t border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider text-center mb-3">Pilihan Cepat Akun Demo (1-Click Fill)</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button type="button" onclick="fillCreds('admin@uinsi.ac.id', 'Password123!')" class="p-2.5 rounded-xl border border-indigo-100 bg-indigo-50/50 hover:bg-indigo-100/60 text-indigo-700 font-semibold transition-colors text-left cursor-pointer">
                        <span class="block text-[11px] text-indigo-500">Demo Admin:</span>
                        admin@uinsi.ac.id
                    </button>
                    <button type="button" onclick="fillCreds('fauzi@mhs.uinsi.ac.id', 'Password123!')" class="p-2.5 rounded-xl border border-emerald-100 bg-emerald-50/50 hover:bg-emerald-100/60 text-emerald-700 font-semibold transition-colors text-left cursor-pointer">
                        <span class="block text-[11px] text-emerald-500">Demo Mahasiswa:</span>
                        fauzi@mhs.uinsi.ac.id
                    </button>
                </div>
            </div>

            <div class="mt-6 text-center text-xs text-slate-500">
                Belum memiliki akun mahasiswa?
                <a href="{{ route('register') }}" class="font-bold text-[#7867F5] hover:underline ml-1">Daftar sekarang</a>
            </div>
        </div>
    </div>
</div>

<script>
    function fillCreds(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
