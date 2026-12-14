<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing(['user', 'event', 'items.ticketType', 'payment']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftaran event '.$this->order->event->title.' berhasil dibuat',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-registered',
        );
    }
}
