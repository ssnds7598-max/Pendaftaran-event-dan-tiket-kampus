<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Digital — {{ $ticket->ticket_code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            background: #F4F5FA;
            padding: 30px;
            color: #1e293b;
            font-size: 12px;
        }

        .ticket-wrapper {
            max-width: 680px;
            margin: 0 auto;
        }

        /* Header strip */
        .ticket-header {
            background: linear-gradient(135deg, #10172B 0%, #1e2a4a 50%, #7867F5 100%);
            border-radius: 20px 20px 0 0;
            padding: 28px 32px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .ticket-header::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 180px;
            height: 180px;
            background: rgba(120, 103, 245, 0.3);
            border-radius: 50%;
        }
        .ticket-header::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: 30%;
            width: 200px;
            height: 200px;
            background: rgba(34, 191, 163, 0.15);
            border-radius: 50%;
        }

        .brand-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .brand-name span { color: #7867F5; }
        .brand-sub {
            font-size: 9px;
            color: #94a3b8;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .badge-valid { background: #22BFA3; color: #0f172a; }
        .badge-used  { background: #f59e0b; color: #0f172a; }
        .badge-cancelled { background: #ef4444; color: white; }

        .event-category {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            color: white;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .event-title {
            font-size: 20px;
            font-weight: 900;
            line-height: 1.25;
            margin-bottom: 4px;
        }

        .event-organizer {
            font-size: 10px;
            color: #94a3b8;
        }

        /* Perforated divider */
        .perforated {
            background: white;
            border-left: 3px dashed #e2e8f0;
            border-right: 3px dashed #e2e8f0;
            height: 2px;
            border-top: 2px dashed #e2e8f0;
            position: relative;
        }
        .perf-circle-left, .perf-circle-right {
            position: absolute;
            width: 20px;
            height: 20px;
            background: #F4F5FA;
            border-radius: 50%;
            top: -10px;
        }
        .perf-circle-left  { left: -13px; }
        .perf-circle-right { right: -13px; }

        /* Body */
        .ticket-body {
            background: white;
            padding: 28px 32px;
            border-radius: 0;
        }

        .body-grid {
            display: table;
            width: 100%;
        }
        .body-left  { display: table-cell; width: 65%; vertical-align: top; padding-right: 24px; }
        .body-right { display: table-cell; width: 35%; vertical-align: middle; text-align: center; }

        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-row:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }

        .info-cell {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 10px;
        }
        .info-label {
            font-size: 8.5px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .info-value {
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
        }
        .info-value.violet { color: #7867F5; font-family: 'DejaVu Sans Mono', monospace; }
        .info-value.mint   { color: #22BFA3; }
        .info-value.mono   { font-family: 'DejaVu Sans Mono', monospace; font-size: 13px; font-weight: 900; }

        /* QR Panel */
        .qr-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            text-align: center;
        }
        .qr-panel img, .qr-panel svg {
            max-width: 160px;
            height: auto;
            display: block;
            margin: 0 auto 10px;
        }
        .qr-label {
            font-size: 8.5px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .qr-token {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 7.5px;
            color: #94a3b8;
            word-break: break-all;
            margin-top: 4px;
        }

        /* Checkin info */
        .checkin-box {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 10px;
            padding: 10px 14px;
            margin-top: 16px;
        }
        .checkin-box p { font-size: 10px; color: #92400e; }
        .checkin-box .ci-label { font-weight: 700; margin-bottom: 2px; }

        /* Footer */
        .ticket-footer {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-top: none;
            border-radius: 0 0 20px 20px;
            padding: 14px 32px;
            text-align: center;
        }
        .ticket-footer p {
            font-size: 9px;
            color: #94a3b8;
            line-height: 1.6;
        }
        .ticket-footer .footer-title {
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 4px;
        }

        /* Security strip */
        .security-strip {
            margin-top: 20px;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 14px 20px;
            text-align: center;
        }
        .security-strip p {
            font-size: 9px;
            color: #94a3b8;
        }
        .security-strip .sec-title {
            font-size: 10px;
            font-weight: 700;
            color: #7867F5;
            margin-bottom: 6px;
        }
        .sec-row { display: table; width: 100%; margin-top: 8px; }
        .sec-cell { display: table-cell; text-align: center; }
        .sec-value { font-weight: 700; color: #334155; font-size: 9.5px; }
        .sec-label { color: #94a3b8; font-size: 8.5px; }

        /* Watermark */
        .watermark {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 8px;
            color: #cbd5e1;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="ticket-wrapper">

    {{-- ═══ HEADER ═══ --}}
    <div class="ticket-header">
        <div class="brand-row">
            <div>
                <div class="brand-name">Event<span>Kampus</span> UINSI</div>
                <div class="brand-sub">Digital Campus Event Pass</div>
            </div>
            <div>
                <span class="status-badge
                    {{ $ticket->status === 'valid' ? 'badge-valid' : ($ticket->status === 'used' ? 'badge-used' : 'badge-cancelled') }}">
                    {{ $ticket->status === 'valid' ? '● TIKET VALID' : ($ticket->status === 'used' ? '✓ TELAH CHECK-IN' : 'DIBATALKAN') }}
                </span>
            </div>
        </div>

        <div class="event-category">{{ $ticket->event->category->name }}</div>
        <div class="event-title">{{ $ticket->event->title }}</div>
        <div class="event-organizer">Penyelenggara: {{ $ticket->event->organizer_name }}</div>
    </div>

    {{-- ═══ PERFORATED DIVIDER ═══ --}}
    <div class="perforated">
        <div class="perf-circle-left"></div>
        <div class="perf-circle-right"></div>
    </div>

    {{-- ═══ BODY ═══ --}}
    <div class="ticket-body">
        <div class="body-grid">

            {{-- LEFT — Ticket Info --}}
            <div class="body-left">

                {{-- Row 1: Mahasiswa --}}
                <div class="info-row">
                    <div class="info-cell">
                        <div class="info-label">Nama Mahasiswa</div>
                        <div class="info-value">{{ $ticket->user->name }}</div>
                    </div>
                    <div class="info-cell">
                        <div class="info-label">NIM</div>
                        <div class="info-value violet">{{ $ticket->user->nim ?? '—' }}</div>
                    </div>
                </div>

                {{-- Row 2: Fakultas --}}
                <div class="info-row">
                    <div class="info-cell">
                        <div class="info-label">Fakultas</div>
                        <div class="info-value" style="font-size:11px;">{{ $ticket->user->faculty ?? 'UINSI Samarinda' }}</div>
                    </div>
                    <div class="info-cell">
                        <div class="info-label">Program Studi</div>
                        <div class="info-value" style="font-size:11px;">{{ $ticket->user->study_program ?? '—' }}</div>
                    </div>
                </div>

                {{-- Row 3: Waktu & Lokasi --}}
                <div class="info-row">
                    <div class="info-cell">
                        <div class="info-label">Waktu Pelaksanaan</div>
                        <div class="info-value" style="font-size:11px;">{{ $ticket->event->start_date->translatedFormat('d F Y') }}</div>
                        <div class="info-value" style="font-size:11px; color:#7867F5;">{{ $ticket->event->start_date->format('H:i') }} WITA</div>
                    </div>
                    <div class="info-cell">
                        <div class="info-label">Lokasi / Venue</div>
                        <div class="info-value" style="font-size:11px;">{{ $ticket->event->location_name }}</div>
                    </div>
                </div>

                {{-- Row 4: Ticket Code & Type --}}
                <div class="info-row" style="border-bottom:none; padding-bottom:0; margin-bottom:0;">
                    <div class="info-cell">
                        <div class="info-label">Nomor Tiket</div>
                        <div class="info-value mono">{{ $ticket->ticket_code }}</div>
                    </div>
                    <div class="info-cell">
                        <div class="info-label">Jenis Tiket</div>
                        <div class="info-value mint">{{ $ticket->ticketType->name }}</div>
                    </div>
                </div>

                {{-- Check-in Info --}}
                @if ($ticket->checkIn)
                <div class="checkin-box">
                    <p class="ci-label">Telah Diverifikasi Masuk:</p>
                    <p>{{ $ticket->checkIn->check_in_time->translatedFormat('d F Y, H:i:s') }} WITA</p>
                </div>
                @endif
            </div>

            {{-- RIGHT — QR Code --}}
            <div class="body-right">
                <div class="qr-panel">
                    {!! $ticket->getQrCodeSvg(160) !!}
                    <div class="qr-label">Pindai Saat Masuk</div>
                    <div class="qr-token">{{ $ticket->qr_token }}</div>
                </div>
            </div>

        </div>
    </div>

    {{-- ═══ FOOTER ═══ --}}
    <div class="ticket-footer">
        <div class="footer-title">EventKampus — Platform Event &amp; Tiket Digital UINSI Samarinda</div>
        <p>
            Tunjukkan tiket digital ini kepada panitia di pintu masuk untuk dipindai. Tiket hanya berlaku 1x.
            Dilarang memfotokopi atau menduplikasi QR Code ini untuk disalahgunakan.
        </p>
    </div>

    {{-- ═══ SECURITY STRIP ═══ --}}
    <div class="security-strip">
        <div class="sec-title">🔒 Informasi Validasi Tiket</div>
        <div class="sec-row">
            <div class="sec-cell">
                <div class="sec-label">Diterbitkan</div>
                <div class="sec-value">{{ $ticket->created_at->translatedFormat('d M Y, H:i') }}</div>
            </div>
            <div class="sec-cell">
                <div class="sec-label">Order ID</div>
                <div class="sec-value">{{ $ticket->order->order_number ?? '—' }}</div>
            </div>
            <div class="sec-cell">
                <div class="sec-label">Status Pembayaran</div>
                <div class="sec-value">{{ strtoupper($ticket->order->status ?? 'paid') }}</div>
            </div>
            <div class="sec-cell">
                <div class="sec-label">Dicetak</div>
                <div class="sec-value">{{ now()->translatedFormat('d M Y, H:i') }}</div>
            </div>
        </div>
        <p style="margin-top:8px; font-size:8px; color:#94a3b8;">
            Verifikasi tiket secara resmi hanya melalui sistem QR Scanner EventKampus UINSI.
            Hubungi panitia jika terdapat ketidaksesuaian data.
        </p>
    </div>

</div>

<div class="watermark">EventKampus UINSI Samarinda &copy; {{ date('Y') }}</div>
</body>
</html>
