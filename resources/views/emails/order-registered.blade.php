<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran event diterima</title>
</head>
<body style="margin:0;background:#f4f5fa;color:#172033;font-family:Arial,sans-serif;padding:32px 16px;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:20px;overflow:hidden;">
        <div style="background:#10172b;color:#fff;padding:28px 32px;">
            <p style="margin:0;color:#22bfa3;font-size:12px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">EventKampus UINSI</p>
            <h1 style="margin:12px 0 0;font-size:24px;">Pendaftaran event diterima</h1>
        </div>
        <div style="padding:28px 32px;">
            <p>Halo {{ $order->user->name }},</p>
            <p>Pendaftaran Anda untuk <strong>{{ $order->event->title }}</strong> berhasil dibuat.</p>
            <p style="margin:20px 0;">
                <strong>Nomor pesanan:</strong> {{ $order->order_number }}<br>
                <strong>Total:</strong> {{ $order->formatted_total }}<br>
                <strong>Status:</strong> Menunggu pembayaran
            </p>
            @if ($order->payment?->payment_url)
                <p>
                    <a href="{{ $order->payment->payment_url }}" style="display:inline-block;padding:12px 18px;background:#6755e3;color:#fff;text-decoration:none;font-weight:bold;border-radius:10px;">Lanjutkan Pembayaran</a>
                </p>
            @endif
            <p>
                <a href="{{ route('student.orders.show', $order->id) }}" style="color:#6755e3;font-weight:bold;">Lihat detail pesanan</a>
            </p>
            <p style="color:#64748b;font-size:13px;">Tiket digital akan diterbitkan setelah pembayaran berhasil dikonfirmasi.</p>
        </div>
    </div>
</body>
</html>
