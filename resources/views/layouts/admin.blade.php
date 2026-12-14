<!DOCTYPE html>
<html lang="id" class="h-full bg-[#0a0f1d]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard — EventKampus UINSI')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS / Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false }" class="h-full bg-[#f3f0e9] font-sans antialiased text-slate-800">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Backdrop for Mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/80 backdrop-blur-xs lg:hidden"></div>

        <!-- Sidebar Navigation -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-72 bg-[#10172B] border-r border-slate-800 flex flex-col transition-transform duration-300 ease-in-out lg:static lg:translate-x-0">
            <!-- Brand -->
            <div class="h-20 flex items-center px-6 border-b border-slate-800 gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#7867F5] to-[#22BFA3] p-0.5 shadow-md shadow-[#7867F5]/20">
                    <div class="w-full h-full bg-[#10172B] rounded-[14px] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#22BFA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <span class="font-bold text-lg text-white tracking-tight">Event<span class="text-[#7867F5]">Kampus</span></span>
                    <p class="text-[10px] text-[#22BFA3] font-semibold tracking-wider uppercase">Admin Portal</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5">
                <p class="px-3 pb-2 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-[#7867F5] text-white shadow-md shadow-[#7867F5]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.events.*') ? 'bg-[#7867F5] text-white shadow-md shadow-[#7867F5]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Kelola Event
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.categories.*') ? 'bg-[#7867F5] text-white shadow-md shadow-[#7867F5]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Kategori Event
                </a>

                <a href="{{ route('admin.tickets.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.tickets.*') ? 'bg-[#7867F5] text-white shadow-md shadow-[#7867F5]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    Manajemen Tiket
                </a>

                <a href="{{ route('admin.transactions.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.transactions.*') ? 'bg-[#7867F5] text-white shadow-md shadow-[#7867F5]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    Transaksi & Pendaftaran
                </a>

                <div class="pt-4 pb-1">
                    <p class="px-3 pb-2 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Validasi & Verifikasi</p>
                </div>

                <a href="{{ route('admin.scanner.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.scanner.*') ? 'bg-gradient-to-r from-[#22BFA3] to-teal-600 text-white shadow-md shadow-[#22BFA3]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    QR Scanner Tiket
                </a>

                <a href="{{ route('admin.checkins.logs') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.checkins.*') ? 'bg-[#7867F5] text-white shadow-md shadow-[#7867F5]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    Riwayat Check-In
                </a>

                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.reports.*') ? 'bg-[#7867F5] text-white shadow-md shadow-[#7867F5]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Laporan & Analisis
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.users.*') ? 'bg-[#7867F5] text-white shadow-md shadow-[#7867F5]/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }} transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Pengguna & Verifikasi
                </a>
            </div>

            <!-- Sidebar Bottom: Back to site & Logout -->
            <div class="p-4 border-t border-slate-800 space-y-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-300 hover:bg-slate-800/70 hover:text-white transition-colors">
                    <svg class="w-4 h-4 text-[#22BFA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Buka Website Utama
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout Administrator
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Admin Topbar -->
            <header class="h-20 bg-[#10172B] border-b border-white/10 flex items-center justify-between px-6 z-10 shadow-sm shadow-slate-950/10">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="p-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 lg:hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h1 class="text-base font-bold text-white leading-tight">@yield('page_title', 'Dashboard')</h1>
                        <p class="text-xs text-slate-400">EventKampus <span class="text-slate-600">/</span> UINSI Samarinda Admin Portal</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 pl-4 border-l border-white/10">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#7867F5] to-[#22BFA3] text-white flex items-center justify-center font-bold text-xs shadow-xs shadow-[#7867F5]/30">
                            ADM
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-xs font-bold text-white leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-[#7ce2d0] font-semibold leading-tight">Super Administrator</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Page Content -->
            <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-[radial-gradient(ellipse_at_top_right,rgba(120,103,245,0.08),transparent_36%),#f3f0e9]">
                <div class="max-w-7xl mx-auto">
                    @include('components.alert')
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
