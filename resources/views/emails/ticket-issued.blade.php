<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket event Anda siap</title>
</head>
<body style="margin:0;background:#f4f5fa;color:#172033;font-family:Arial,sans-serif;padding:32px 16px;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:20px;overflow:hidden;">
        <div style="background:#10172b;color:#fff;padding:28px 32px;">
            <p style="margin:0;color:#22bfa3;font-size:12px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">EventKampus UINSI</p>
            <h1 style="margin:12px 0 0;font-size:24px;">Tiket digital Anda sudah siap</h1>
        </div>
        <div style="padding:28px 32px;">
            <p>Halo {{ $order->user->name }},</p>
            <p>Pendaftaran untuk <strong>{{ $order->event->title }}</strong> berhasil. Simpan tiket digital Anda dan tunjukkan QR code saat check-in.</p>
            <p style="margin:20px 0;">
                <strong>Waktu:</strong> {{ $order->event->start_date->translatedFormat('d F Y, H:i') }} WITA<br>
                <strong>Lokasi:</strong> {{ $order->event->location_name }}<br>
                <strong>Nomor pesanan:</strong> {{ $order->order_number }}
            </p>
            @foreach ($order->tickets as $ticket)
                <div style="margin:16px 0;padding:16px;border:1px solid #e2e8f0;border-radius:12px;">
                    <strong>{{ $ticket->ticketType->name }}</strong><br>
                    <span style="color:#64748b;font-family:monospace;">{{ $ticket->ticket_code }}</span><br>
                    <a href="{{ route('student.tickets.pdf', $ticket->ticket_code) }}" style="display:inline-block;margin-top:8px;color:#6755e3;font-weight:bold;">Unduh PDF tiket</a>
                </div>
            @endforeach
            <p style="color:#64748b;font-size:13px;">Tautan tiket memerlukan login ke akun EventKampus yang terdaftar.</p>
        </div>
    </div>
</body>
</html>
