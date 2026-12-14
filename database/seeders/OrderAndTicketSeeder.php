<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderAndTicketSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $student1 = User::where('email', 'fauzi@mhs.uinsi.ac.id')->first();
        $student2 = User::where('email', 'siti@mhs.uinsi.ac.id')->first();
        $event1 = Event::where('slug', 'uinsi-national-tech-summit-2026')->first();
        $event2 = Event::where('slug', 'workshop-uiux-modern-web-uinsi-2026')->first();

        if (!$student1 || !$student2 || !$event1 || !$event2) {
            return;
        }

        $freeTicketType1 = $event1->ticketTypes()->where('price', 0)->first();
        $paidTicketType1 = $event1->ticketTypes()->where('price', '>', 0)->first();
        $freeTicketType2 = $event2->ticketTypes()->where('price', 0)->first();

        // 1. Order 1: Free Registration by Student 1 (Ahmad Fauzi) for Tech Summit
        if ($freeTicketType1) {
            $order1 = Order::firstOrCreate(
                ['order_number' => 'ORD-20261124-UINSI001'],
                [
                    'user_id' => $student1->id,
                    'event_id' => $event1->id,
                    'total_amount' => 0,
                    'status' => 'paid',
                    'expires_at' => null,
                    'notes' => 'Pendaftaran tiket gratis mahasiswa UINSI',
                ]
            );

            OrderItem::firstOrCreate(
                ['order_id' => $order1->id, 'ticket_type_id' => $freeTicketType1->id],
                [
                    'quantity' => 1,
                    'unit_price' => 0,
                    'subtotal' => 0,
                ]
            );

            Payment::firstOrCreate(
                ['order_id' => $order1->id],
                [
                    'payment_reference' => 'PAY-FREE-' . Str::upper(Str::random(10)),
                    'payment_method' => 'free',
                    'amount' => 0,
                    'status' => 'success',
                    'paid_at' => now()->subDays(2),
                ]
            );

            $ticket1 = Ticket::firstOrCreate(
                ['ticket_code' => 'TCK-UINSI-2026-001'],
                [
                    'order_id' => $order1->id,
                    'ticket_type_id' => $freeTicketType1->id,
                    'event_id' => $event1->id,
                    'user_id' => $student1->id,
                    'qr_token' => 'QR-UINSI-' . Str::random(32),
                    'status' => 'valid',
                ]
            );

            ActivityLog::record('ticket_issued', "Tiket digital {$ticket1->ticket_code} berhasil diterbitkan untuk {$student1->name}", null, $student1->id);
        }

        // 2. Order 2: Free Registration by Student 2 (Siti Nurhaliza) for Workshop
        if ($freeTicketType2) {
            $order2 = Order::firstOrCreate(
                ['order_number' => 'ORD-20261124-UINSI002'],
                [
                    'user_id' => $student2->id,
                    'event_id' => $event2->id,
                    'total_amount' => 0,
                    'status' => 'paid',
                    'expires_at' => null,
                    'notes' => 'Pendaftaran bootcamp UI/UX',
                ]
            );

            OrderItem::firstOrCreate(
                ['order_id' => $order2->id, 'ticket_type_id' => $freeTicketType2->id],
                [
                    'quantity' => 1,
                    'unit_price' => 0,
                    'subtotal' => 0,
                ]
            );

            Payment::firstOrCreate(
                ['order_id' => $order2->id],
                [
                    'payment_reference' => 'PAY-FREE-' . Str::upper(Str::random(10)),
                    'payment_method' => 'free',
                    'amount' => 0,
                    'status' => 'success',
                    'paid_at' => now()->subDay(),
                ]
            );

            $ticket2 = Ticket::firstOrCreate(
                ['ticket_code' => 'TCK-UINSI-2026-002'],
                [
                    'order_id' => $order2->id,
                    'ticket_type_id' => $freeTicketType2->id,
                    'event_id' => $event2->id,
                    'user_id' => $student2->id,
                    'qr_token' => 'QR-UINSI-' . Str::random(32),
                    'status' => 'used', // already checked in for demonstration!
                ]
            );

            CheckIn::firstOrCreate(
                ['ticket_id' => $ticket2->id],
                [
                    'event_id' => $event2->id,
                    'scanned_by' => $admin ? $admin->id : null,
                    'check_in_time' => now()->subHours(2),
                    'notes' => 'Checked in via Gate A Laboratorium',
                ]
            );

            ActivityLog::record('check_in', "Check-in berhasil untuk tiket {$ticket2->ticket_code} oleh panitia", null, $admin ? $admin->id : null);
        }

        // 3. Order 3: Paid Ticket by Student 1 for Tech Summit (Umum / VIP)
        if ($paidTicketType1) {
            $order3 = Order::firstOrCreate(
                ['order_number' => 'ORD-20261124-UINSI003'],
                [
                    'user_id' => $student1->id,
                    'event_id' => $event1->id,
                    'total_amount' => $paidTicketType1->price,
                    'status' => 'paid',
                    'expires_at' => now()->addDay(),
                    'notes' => 'Pemesanan tiket berbayar',
                ]
            );

            OrderItem::firstOrCreate(
                ['order_id' => $order3->id, 'ticket_type_id' => $paidTicketType1->id],
                [
                    'quantity' => 1,
                    'unit_price' => $paidTicketType1->price,
                    'subtotal' => $paidTicketType1->price,
                ]
            );

            Payment::firstOrCreate(
                ['order_id' => $order3->id],
                [
                    'payment_reference' => 'MIDTRANS-UINSI-' . Str::upper(Str::random(10)),
                    'payment_method' => 'qris',
                    'amount' => $paidTicketType1->price,
                    'status' => 'settlement',
                    'snap_token' => 'mock_snap_token_' . Str::random(20),
                    'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . Str::random(10),
                    'payload' => ['transaction_status' => 'settlement', 'payment_type' => 'qris'],
                    'paid_at' => now()->subHours(5),
                ]
            );

            $ticket3 = Ticket::firstOrCreate(
                ['ticket_code' => 'TCK-UINSI-2026-003'],
                [
                    'order_id' => $order3->id,
                    'ticket_type_id' => $paidTicketType1->id,
                    'event_id' => $event1->id,
                    'user_id' => $student1->id,
                    'qr_token' => 'QR-UINSI-' . Str::random(32),
                    'status' => 'valid',
                ]
            );

            ActivityLog::record('payment_received', "Pembayaran Rp " . number_format($paidTicketType1->price, 0) . " diterima untuk order {$order3->order_number}", null, $student1->id);
        }
    }
}
