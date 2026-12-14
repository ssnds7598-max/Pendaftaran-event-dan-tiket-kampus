<?php

namespace App\Services;

use App\Mail\OrderRegisteredMail;
use App\Mail\TicketIssuedMail;
use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class OrderNotificationService
{
    public function sendRegistrationEmail(Order $order): bool
    {
        $order->loadMissing(['user', 'event', 'items.ticketType', 'payment', 'tickets.ticketType']);

        $email = $order->isPaid()
            ? new TicketIssuedMail($order)
            : new OrderRegisteredMail($order);

        return $this->sendEmail($order, $email);
    }

    public function sendPaymentConfirmedEmail(Order $order): bool
    {
        $order->loadMissing(['user', 'event', 'items.ticketType', 'payment', 'tickets.ticketType']);

        return $this->sendEmail($order, new TicketIssuedMail($order));
    }

    private function sendEmail(Order $order, Mailable $mail): bool
    {
        try {
            if (! app()->environment('testing') && in_array(config('mail.default'), ['log', 'array'], true)) {
                throw new RuntimeException('Pengiriman email nyata belum dikonfigurasi. Atur MAIL_MAILER dan kredensial penyedia email.');
            }

            Mail::to($order->user->email)->send($mail);

            return true;
        } catch (Throwable $exception) {
            Log::error('Order registration email could not be sent.', [
                'order_number' => $order->order_number,
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
