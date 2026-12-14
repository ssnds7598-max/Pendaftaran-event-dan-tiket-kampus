@extends('layouts.admin')

@section('title', 'QR Code Scanner & Check-In — Admin EventKampus UINSI')
@section('page_title', 'QR Scanner & Validasi Tiket')

@section('content')
<div class="space-y-6" x-data="scannerComponent()">
    <!-- Header Card -->
    <div class="bg-gradient-to-r from-[#10172B] to-[#18223C] rounded-3xl p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xl">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#22BFA3]/20 text-[#22BFA3] text-xs font-semibold mb-2">
                <span class="w-2 h-2 rounded-full bg-[#22BFA3] animate-pulse"></span>
                Sistem Validasi Tiket Pintu Masuk
            </div>
            <h2 class="text-xl font-bold">QR Scanner Tiket Digital Mahasiswa</h2>
            <p class="text-xs text-slate-300 mt-0.5">Pindai kode QR digital peserta menggunakan kamera perangkat atau input token manual.</p>
        </div>

        <!-- Target Event Selector -->
        <div class="w-full sm:w-72">
            <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1">Filter Event Khusus</label>
            <select x-model="selectedEventId" class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white outline-hidden">
                <option value="">Semua Event (Validasi Bebas)</option>
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Main Scanner Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Camera Preview & Manual Input (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Camera Scanner Box -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#7867F5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Pemindai Kamera Langsung (Live Camera)
                    </h3>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="startScanner()" x-show="!scannerActive" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-[#7867F5] text-white hover:bg-[#6755e3] transition-colors cursor-pointer">
                            Aktifkan Kamera
                        </button>
                        <button type="button" @click="stopScanner()" x-show="scannerActive" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-500 text-white hover:bg-rose-600 transition-colors cursor-pointer">
                            Matikan Kamera
                        </button>
                    </div>
                </div>

                <!-- Video Scanner Target -->
                <div class="relative bg-slate-900 rounded-2xl overflow-hidden min-h-[300px] flex items-center justify-center text-center p-4">
                    <div id="qr-reader" class="w-full max-w-md mx-auto" style="border: none !important;"></div>
                    <div x-show="!scannerActive" class="text-slate-400 space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-300">Kamera saat ini tidak aktif</p>
                        <p class="text-[11px] text-slate-500 max-w-xs mx-auto">Klik "Aktifkan Kamera" di atas atau masukkan kode token secara manual di bawah.</p>
                    </div>
                </div>

                <!-- Manual Input Bar -->
                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Input Manual Nomor Tiket / Token QR</label>
                    <form @submit.prevent="submitManualToken()" class="flex items-center gap-2">
                        <input type="text" x-model="manualToken" placeholder="Contoh: TCK-UINSI-2026-001 atau token QR..." required
                            class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-mono outline-hidden text-slate-900">
                        <button type="submit" :disabled="isLoading" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#10172B] hover:bg-[#7867F5] text-white shadow-xs transition-colors cursor-pointer disabled:opacity-50">
                            <span x-show="!isLoading">Periksa Tiket</span>
                            <span x-show="isLoading">Memeriksa...</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Validation Result Banner (Dynamic) -->
            <div x-show="scanResult !== null" x-transition class="rounded-3xl p-6 border shadow-lg space-y-4"
                :class="{
                    'bg-emerald-50 border-emerald-300 text-emerald-950': scanResult && scanResult.status === 'SUCCESS',
                    'bg-amber-50 border-amber-300 text-amber-950': scanResult && scanResult.status === 'ALREADY USED',
                    'bg-rose-50 border-rose-300 text-rose-950': scanResult && scanResult.status === 'INVALID'
                }">
                <!-- Header Result Status -->
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <template x-if="scanResult && scanResult.status === 'SUCCESS'">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-md">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                        </template>
                        <template x-if="scanResult && scanResult.status === 'ALREADY USED'">
                            <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-md">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                        </template>
                        <template x-if="scanResult && scanResult.status === 'INVALID'">
                            <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-md">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </div>
                        </template>

                        <div>
                            <span class="text-xs font-black uppercase tracking-wider block" x-text="scanResult ? scanResult.status : ''"></span>
                            <h3 class="text-xl font-black leading-tight" x-text="scanResult ? scanResult.title : ''"></h3>
                            <p class="text-xs mt-0.5 opacity-90" x-text="scanResult ? scanResult.message : ''"></p>
                        </div>
                    </div>

                    <button @click="scanResult = null" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Participant Details Card if available -->
                <template x-if="scanResult && scanResult.ticket_data">
                    <div class="mt-4 pt-4 border-t border-black/10 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div>
                            <span class="block text-[10px] font-bold opacity-60 uppercase">Nama Peserta</span>
                            <span class="font-bold block mt-0.5" x-text="scanResult.ticket_data.student_name"></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold opacity-60 uppercase">NIM</span>
                            <span class="font-bold block mt-0.5 font-mono" x-text="scanResult.ticket_data.nim || '-'"></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold opacity-60 uppercase">Nomor Tiket</span>
                            <span class="font-mono font-bold block mt-0.5" x-text="scanResult.ticket_data.ticket_code"></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold opacity-60 uppercase">Jenis Tiket</span>
                            <span class="font-bold block mt-0.5" x-text="scanResult.ticket_data.ticket_type"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Right: Recent Check-Ins Log Feed (1 Col) -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="font-bold text-sm text-slate-900">Check-In Terakhir</h3>
                    <a href="{{ route('admin.checkins.logs') }}" class="text-xs text-[#7867F5] font-bold hover:underline">Semua Log &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse ($recentCheckIns as $rci)
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-900 truncate max-w-[140px]">{{ $rci->ticket->user->name }}</span>
                                <span class="text-[10px] font-bold text-teal-700 bg-teal-100 px-2 py-0.5 rounded-sm">
                                    {{ $rci->check_in_time->translatedFormat('H:i') }}
                                </span>
                            </div>
                            <p class="text-[11px] text-[#7867F5] font-mono">NIM: {{ $rci->ticket->user->nim ?? '-' }}</p>
                            <p class="text-[10px] text-slate-400 truncate">{{ $rci->event->title }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada peserta yang check-in hari ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- Scan Sound Player -->
            <audio id="beep-success" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>
            <audio id="beep-error" src="https://assets.mixkit.co/active_storage/sfx/2874/2874-preview.mp3" preload="auto"></audio>
        </div>
    </div>
</div>

<!-- HTML5-QRCode Scanner Script -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    function scannerComponent() {
        return {
            selectedEventId: '',
            manualToken: '',
            isLoading: false,
            scannerActive: false,
            html5QrCode: null,
            scanResult: null,

            startScanner() {
                this.scannerActive = true;
                this.$nextTick(() => {
                    this.html5QrCode = new Html5Qrcode("qr-reader");
                    const config = { fps: 10, qrbox: { width: 250, height: 250 } };
                    this.html5QrCode.start(
                        { facingMode: "environment" },
                        config,
                        (decodedText) => {
                            this.validateToken(decodedText);
                        },
                        (errorMessage) => {
                            // ignore frame errors
                        }
                    ).catch(err => {
                        console.error("Camera access error:", err);
                        alert("Tidak dapat mengakses kamera: " + err);
                        this.scannerActive = false;
                    });
                });
            },

            stopScanner() {
                if (this.html5QrCode) {
                    this.html5QrCode.stop().then(() => {
                        this.scannerActive = false;
                    }).catch(err => console.error(err));
                } else {
                    this.scannerActive = false;
                }
            },

            submitManualToken() {
                if (!this.manualToken) return;
                this.validateToken(this.manualToken);
                this.manualToken = '';
            },

            validateToken(token) {
                if (this.isLoading) return;
                this.isLoading = true;

                fetch("{{ route('admin.scanner.scan') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        qr_token: token,
                        event_id: this.selectedEventId || null
                    })
                })
                .then(res => res.json())
                .then(data => {
                    this.scanResult = data;
                    if (data.status === 'SUCCESS') {
                        document.getElementById('beep-success').play();
                    } else {
                        document.getElementById('beep-error').play();
                    }
                })
                .catch(err => {
                    console.error("Scan request failed:", err);
                    this.scanResult = {
                        status: 'INVALID',
                        title: 'Koneksi Gagal',
                        message: 'Gagal menghubungi server untuk verifikasi tiket.'
                    };
                })
                .finally(() => {
                    this.isLoading = false;
                });
            }
        };
    }
</script>
@endsection
