<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class TicketService
{
    /**
     * Generate unique ticket code
     */
    public function generateTicketCode(): string
    {
        do {
            $code = 'TCK-'.date('Ymd').'-'.strtoupper(Str::random(6));
        } while (Ticket::where('ticket_code', $code)->exists());

        return $code;
    }

    /**
     * Generate secure unguessable QR token
     */
    public function generateQrToken(): string
    {
        do {
            $token = 'EK-'.Str::uuid()->toString().'-'.Str::random(16);
        } while (Ticket::where('qr_token', $token)->exists());

        return $token;
    }

    /**
     * Issue tickets for an order
     *
     * @return Collection<Ticket>
     */
    public function issueTicketsForOrder(Order $order)
    {
        $issuedTickets = collect();

        foreach ($order->items as $item) {
            for ($i = 0; $i < $item->quantity; $i++) {
                $ticket = Ticket::create([
                    'ticket_code' => $this->generateTicketCode(),
                    'order_id' => $order->id,
                    'ticket_type_id' => $item->ticket_type_id,
                    'event_id' => $order->event_id,
                    'user_id' => $order->user_id,
                    'qr_token' => $this->generateQrToken(),
                    'status' => 'valid',
                ]);
                $issuedTickets->push($ticket);
            }
        }

        return $issuedTickets;
    }
}
