<nav x-data="{ open: false, userDropdown: false }" class="sticky top-0 z-50 border-b border-white/10 bg-[#0a0f1d]/95 text-white shadow-lg shadow-slate-950/10 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#7867F5] to-[#22BFA3] p-0.5 shadow-lg shadow-[#7867F5]/20 group-hover:scale-105 transition-transform duration-300">
                        <div class="w-full h-full bg-[#10172B] rounded-[14px] flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#7ce2d0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-xl tracking-tight text-white">Event<span class="text-[#7ce2d0]">Kampus</span></span>
                            <span class="px-1.5 py-0.5 text-[10px] font-semibold bg-[#22BFA3]/10 text-[#7ce2d0] rounded-md border border-[#22BFA3]/20">UINSI</span>
                        </div>
                        <p class="text-[11px] text-slate-400 font-medium">UIN Sultan Aji Muhammad Idris</p>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'text-white bg-white/10 shadow-xs' : 'text-slate-300 hover:text-white hover:bg-white/5' }} transition-colors">
                        Beranda
                    </a>
                    <a href="{{ route('events.explore') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('events.explore') ? 'text-white bg-white/10 shadow-xs' : 'text-slate-300 hover:text-white hover:bg-white/5' }} transition-colors">
                        Jelajah Event
                    </a>
                    <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('categories.index') ? 'text-white bg-white/10 shadow-xs' : 'text-slate-300 hover:text-white hover:bg-white/5' }} transition-colors">
                        Kategori
                    </a>
                </div>
            </div>

            <!-- Right Actions (Auth / Buttons) -->
            <div class="hidden md:flex items-center gap-4">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-[#7867F5] to-indigo-600 text-white shadow-md shadow-[#7867F5]/25 hover:opacity-95 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            Panel Admin
                        </a>
                    @endif

                    <!-- User Dropdown Menu -->
                    <div class="relative" @click.away="userDropdown = false">
                        <button @click="userDropdown = !userDropdown" class="flex items-center gap-3 p-1.5 pl-3 rounded-2xl bg-white/5 border border-white/10 hover:border-white/20 shadow-xs transition-colors cursor-pointer">
                            <div class="text-left">
                                <p class="text-xs font-semibold text-slate-900 leading-tight">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-[#168b78] leading-tight font-medium">{{ auth()->user()->isAdmin() ? 'Administrator' : 'NIM: ' . (auth()->user()->nim ?? 'Mahasiswa') }}</p>
                            </div>
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#7867F5] to-[#22BFA3] text-white flex items-center justify-center font-bold text-sm shadow-xs">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        </button>

                        <div x-show="userDropdown" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-slate-200 shadow-2xl py-2 z-50 text-slate-700">
                            <div class="px-4 py-2 border-b border-slate-100 text-xs">
                                <p class="text-slate-400">Signed in as</p>
                                <p class="font-semibold text-slate-900 truncate">{{ auth()->user()->email }}</p>
                            </div>

                            @if (!auth()->user()->isAdmin())
                                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium hover:bg-slate-50 hover:text-slate-950 transition-colors">
                                    <svg class="w-4 h-4 text-[#7867F5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                    Dashboard Mahasiswa
                                </a>
                                <a href="{{ route('student.tickets.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium hover:bg-slate-50 hover:text-slate-950 transition-colors">
                                    <svg class="w-4 h-4 text-[#22BFA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                    Tiket Digital Saya
                                </a>
                                <a href="{{ route('student.registrations.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium hover:bg-slate-50 hover:text-slate-950 transition-colors">
                                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                    Riwayat Transaksi
                                </a>
                                <a href="{{ route('student.profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium hover:bg-slate-50 hover:text-slate-950 transition-colors">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    Profil Mahasiswa
                                </a>
                            @else
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium hover:bg-slate-50 hover:text-slate-950 transition-colors">
                                    <svg class="w-4 h-4 text-[#7867F5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                    Dashboard Admin
                                </a>
                                <a href="{{ route('admin.events.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium hover:bg-slate-50 hover:text-slate-950 transition-colors">
                                    <svg class="w-4 h-4 text-[#22BFA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    Kelola Event
                                </a>
                                <a href="{{ route('admin.scanner.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium hover:bg-slate-50 hover:text-slate-950 transition-colors">
                                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    QR Scanner Tiket
                                </a>
                            @endif

                            <div class="border-t border-slate-100 my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Keluar / Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-[#7867F5] to-[#22BFA3] text-white shadow-lg shadow-[#7867F5]/25 hover:opacity-95 hover:scale-[1.02] active:scale-100 transition-all">
                        Daftar Mahasiswa
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Toggle Button -->
            <div class="flex md:hidden">
                <button @click="open = !open" class="p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 focus:outline-hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div x-show="open" x-transition class="md:hidden border-t border-white/10 bg-[#10172B] px-4 pt-3 pb-6 space-y-2">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-white hover:bg-white/5">Beranda</a>
        <a href="{{ route('events.explore') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-300 hover:bg-white/5">Jelajah Event</a>
        <a href="{{ route('categories.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-300 hover:bg-white/5">Kategori</a>

        @auth
            <div class="pt-4 border-t border-white/10 space-y-2">
                <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm text-[#6755e3] font-semibold hover:bg-slate-50">Panel Administrator</a>
                @else
                    <a href="{{ route('student.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-300 hover:bg-white/5">Dashboard Mahasiswa</a>
                    <a href="{{ route('student.tickets.index') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-300 hover:bg-white/5">Tiket Digital Saya</a>
                    <a href="{{ route('student.registrations.index') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-300 hover:bg-white/5">Riwayat Pendaftaran</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm text-rose-600 hover:bg-rose-50 font-semibold">Logout</button>
                </form>
            </div>
        @else
            <div class="pt-4 border-t border-slate-200 flex flex-col gap-2">
                <a href="{{ route('login') }}" class="block text-center px-4 py-2 rounded-xl text-sm font-semibold bg-white/10 text-white">Masuk</a>
                <a href="{{ route('register') }}" class="block text-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-[#7867F5] to-[#22BFA3] text-white">Daftar Mahasiswa</a>
            </div>
        @endauth
    </div>
</nav>
