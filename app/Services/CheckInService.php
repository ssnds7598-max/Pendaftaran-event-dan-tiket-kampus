<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\CheckIn;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckInService
{
    /**
     * Validate and process ticket check-in (concurrency safe)
     *
     * @param string $qrToken
     * @param int|null $targetEventId
     * @param User $adminUser
     * @return array
     */
    public function validateAndCheckIn(string $qrToken, ?int $targetEventId, User $adminUser): array
    {
        $qrToken = trim($qrToken);

        if (empty($qrToken)) {
            return [
                'status' => 'INVALID',
                'title' => 'Tiket Tidak Valid',
                'message' => 'Kode QR kosong atau tidak terbaca.',
                'ticket' => null,
            ];
        }

        return DB::transaction(function () use ($qrToken, $targetEventId, $adminUser) {
            /** @var Ticket|null $ticket */
            $ticket = Ticket::with(['user', 'event', 'ticketType', 'order.payment', 'checkIn.scannedByUser'])
                ->where('qr_token', $qrToken)
                ->orWhere('ticket_code', $qrToken)
                ->lockForUpdate()
                ->first();

            // 1. Existence check
            if (!$ticket) {
                return [
                    'status' => 'INVALID',
                    'title' => 'Tiket Tidak Ditemukan',
                    'message' => 'Data tiket tidak ditemukan di sistem EventKampus.',
                    'ticket' => null,
                ];
            }

            // 2. Event match check (if event context provided)
            if ($targetEventId && (int)$ticket->event_id !== (int)$targetEventId) {
                return [
                    'status' => 'INVALID',
                    'title' => 'Event Tidak Sesuai',
                    'message' => "Tiket ini terdaftar untuk event '{$ticket->event->title}', bukan untuk event yang sedang diperiksa.",
                    'ticket' => $ticket,
                ];
            }

            // 3. Payment status check
            if ($ticket->order->status !== 'paid') {
                return [
                    'status' => 'INVALID',
                    'title' => 'Pembayaran Belum Valid',
                    'message' => "Pesanan untuk tiket ini belum lunas (Status: {$ticket->order->status}).",
                    'ticket' => $ticket,
                ];
            }

            // 4. Ticket status cancelled check
            if ($ticket->status === 'cancelled') {
                return [
                    'status' => 'INVALID',
                    'title' => 'Tiket Dibatalkan',
                    'message' => 'Tiket ini telah dibatalkan oleh sistem atau panitia.',
                    'ticket' => $ticket,
                ];
            }

            // 5. Already used check
            if ($ticket->status === 'used' || $ticket->checkIn) {
                $usedAt = $ticket->checkIn ? $ticket->checkIn->check_in_time->translatedFormat('d M Y, H:i:s') : '-';
                $scannedBy = $ticket->checkIn && $ticket->checkIn->scannedByUser ? $ticket->checkIn->scannedByUser->name : 'Panitia';

                return [
                    'status' => 'ALREADY USED',
                    'title' => 'Tiket Sudah Digunakan',
                    'message' => "Tiket telah di-scan sebelumnya pada {$usedAt} oleh {$scannedBy}.",
                    'ticket' => $ticket,
                    'check_in' => $ticket->checkIn,
                ];
            }

            // 6. Valid & successful check-in
            $ticket->update(['status' => 'used']);

            $checkIn = CheckIn::create([
                'ticket_id' => $ticket->id,
                'event_id' => $ticket->event_id,
                'scanned_by' => $adminUser->id,
                'check_in_time' => now(),
                'notes' => 'Check-in berhasil via QR Scanner Panitia',
            ]);

            ActivityLog::record(
                'check_in_success',
                "Check-in berhasil untuk peserta {$ticket->user->name} (NIM: {$ticket->user->nim}) di event {$ticket->event->title}",
                ['ticket_code' => $ticket->ticket_code],
                $adminUser->id
            );

            return [
                'status' => 'SUCCESS',
                'title' => 'Check-in Berhasil',
                'message' => "Peserta atas nama {$ticket->user->name} berhasil diverifikasi masuk.",
                'ticket' => $ticket,
                'check_in' => $checkIn,
            ];
        });
    }
}
