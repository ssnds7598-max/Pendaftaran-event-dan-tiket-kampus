<footer class="bg-[#0A0F1D] border-t border-slate-800 text-slate-400 text-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <!-- Brand & Mission -->
            <div class="md:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#7867F5] to-[#22BFA3] p-0.5 shadow-md">
                        <div class="w-full h-full bg-[#10172B] rounded-[14px] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#22BFA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="font-bold text-xl text-white tracking-tight">Event<span class="text-[#7867F5]">Kampus</span></span>
                        <p class="text-xs text-[#22BFA3] font-medium">UINSI Samarinda</p>
                    </div>
                </div>

                <p class="text-slate-400 text-sm max-w-md leading-relaxed">
                    Platform resmi pendaftaran event, seminar, workshop, dan pemesanan tiket digital mahasiswa Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda.
                </p>

                <p class="text-xs italic text-slate-500">
                    "Your Campus. Your Events. Your Moments."
                </p>
            </div>

            <!-- Quick Links -->
            <div class="space-y-4">
                <h4 class="font-semibold text-white text-sm uppercase tracking-wider">Navigasi Utama</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('events.explore') }}" class="hover:text-white transition-colors">Jelajah Semua Event</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-white transition-colors">Kategori Kegiatan</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk Mahasiswa</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Registrasi Akun Baru</a></li>
                </ul>
            </div>

            <!-- Campus Information -->
            <div class="space-y-4">
                <h4 class="font-semibold text-white text-sm uppercase tracking-wider">Kampus UINSI</h4>
                <p class="text-xs leading-relaxed text-slate-400">
                    <strong class="text-white block mb-1">Kampus 2 UINSI Samarinda:</strong>
                    Jl. H.A.M. Rifaddin, Harapan Baru, Kec. Loa Janan Ilir, Kota Samarinda, Kalimantan Timur 75131
                </p>
                <div class="pt-2 text-xs space-y-1">
                    <p><span class="text-slate-500">Email:</span> event@uinsi.ac.id</p>
                    <p><span class="text-slate-500">Helpdesk:</span> +62 812-3456-7890</p>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-800/80 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} EventKampus UINSI Samarinda. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <span>Pembayaran melalui Midtrans</span>
                <span>•</span>
                <span>Protected with QR Check-In</span>
            </div>
        </div>
    </div>
</footer>
