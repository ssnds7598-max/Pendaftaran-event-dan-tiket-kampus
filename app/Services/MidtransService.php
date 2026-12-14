<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Payment;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use RuntimeException;

class MidtransService
{
    protected TicketService $ticketService;

    protected OrderNotificationService $orderNotificationService;

    public function __construct(TicketService $ticketService, OrderNotificationService $orderNotificationService)
    {
        $this->ticketService = $ticketService;
        $this->orderNotificationService = $orderNotificationService;
        $this->initMidtrans();
    }

    protected function initMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('services.midtrans.is_3ds', true);
    }

    public function createSnapTransaction(Order $order): array
    {
        $serverKey = config('services.midtrans.server_key');
        if (! is_string($serverKey) || trim($serverKey) === '') {
            throw new RuntimeException('Pembayaran belum tersedia. MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        $user = $order->user;
        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'id' => (string) $item->ticket_type_id,
                'price' => (int) $item->unit_price,
                'quantity' => (int) $item->quantity,
                'name' => mb_substr($item->ticketType->name, 0, 50),
            ];
        }

        $customerDetails = [
            'first_name' => $user->name,
            'email' => $user->email,
        ];

        if (is_string($user->phone_number) && trim($user->phone_number) !== '') {
            $customerDetails['phone'] = $user->phone_number;
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => $customerDetails,
            'item_details' => $items,
            'callbacks' => [
                'finish' => route('student.orders.show', $order->id),
            ],
        ];

        try {
            $snapTransaction = Snap::createTransaction($params);
        } catch (Exception $e) {
            Log::error('Midtrans checkout creation failed.', [
                'order_number' => $order->order_number,
                'message' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Midtrans gagal membuat tautan pembayaran. Silakan coba kembali beberapa saat lagi.',
                previous: $e,
            );
        }

        if (! is_string($snapTransaction->token ?? null) || trim($snapTransaction->token) === ''
            || ! is_string($snapTransaction->redirect_url ?? null) || trim($snapTransaction->redirect_url) === '') {
            throw new RuntimeException('Midtrans tidak mengembalikan token dan tautan pembayaran yang valid.');
        }

        return [
            'token' => $snapTransaction->token,
            'redirect_url' => $snapTransaction->redirect_url,
        ];
    }

    public function handleNotification(array $payload): array
    {
        $orderNumber = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? 'midtrans';

        if (! is_string($orderNumber) || ! is_scalar($statusCode) || ! is_scalar($grossAmount)
            || ! is_string($signatureKey) || ! is_string($transactionStatus) || ! is_string($paymentType)
            || ($fraudStatus !== null && ! is_string($fraudStatus))) {
            return ['success' => false, 'message' => 'Missing or invalid notification data'];
        }

        $statusCode = (string) $statusCode;
        $grossAmount = (string) $grossAmount;
        $serverKey = config('services.midtrans.server_key');
        if (! is_string($serverKey) || trim($serverKey) === '') {
            return ['success' => false, 'message' => 'Midtrans server key is not configured'];
        }

        $expectedSignature = hash('sha512', $orderNumber.$statusCode.$grossAmount.$serverKey);
        if (! hash_equals($expectedSignature, $signatureKey)) {
            return ['success' => false, 'message' => 'Invalid signature key'];
        }

        $result = DB::transaction(function () use ($orderNumber, $transactionStatus, $fraudStatus, $paymentType, $payload, $grossAmount) {
            /** @var Order|null $order */
            $order = Order::where('order_number', $orderNumber)->lockForUpdate()->first();

            if (! $order) {
                return ['success' => false, 'message' => "Order {$orderNumber} not found"];
            }

            if (! is_numeric($grossAmount) || (int) round((float) $grossAmount) !== (int) $order->total_amount) {
                return ['success' => false, 'message' => 'Payment amount does not match the order'];
            }

            // Idempotency: if order is already paid, do nothing
            if ($order->status === 'paid') {
                return ['success' => true, 'message' => 'Order is already marked as paid (idempotent)'];
            }

            $payment = Payment::firstOrNew(['order_id' => $order->id]);
            $payment->payment_reference = $payload['transaction_id'] ?? $order->order_number;
            $payment->payment_method = $paymentType;
            $payment->amount = (int) $order->total_amount;
            $payment->payload = $payload;

            $isPaid = false;

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    $payment->status = 'challenge';
                } elseif ($fraudStatus == 'accept') {
                    $isPaid = true;
                }
            } elseif (in_array($transactionStatus, ['settlement', 'success'])) {
                $isPaid = true;
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $payment->status = $transactionStatus;
                $order->update(['status' => $transactionStatus === 'expire' ? 'expired' : 'cancelled']);

                // Release reserved ticket quota safely!
                foreach ($order->items as $item) {
                    $item->ticketType->increment('remaining_quota', $item->quantity);
                }

                ActivityLog::record('order_'.$order->status, "Pesanan {$order->order_number} berstatus {$order->status}, kuota tiket dikembalikan.", null, $order->user_id);
            } elseif ($transactionStatus == 'pending') {
                $payment->status = 'pending';
                $order->update(['status' => 'pending']);
            }

            if ($isPaid) {
                $payment->status = 'settlement';
                $payment->paid_at = now();
                $payment->save();

                $order->update(['status' => 'paid']);

                // Auto issue digital tickets
                $this->ticketService->issueTicketsForOrder($order);

                ActivityLog::record('payment_success', "Pembayaran {$order->formatted_total} untuk order {$order->order_number} sukses.", null, $order->user_id);
            } else {
                $payment->save();
            }

            return [
                'success' => true,
                'order_status' => $order->status,
                'notify_tickets' => $isPaid,
            ];
        });

        if ($result['success'] && ($result['notify_tickets'] ?? false)) {
            $order = Order::with(['user', 'event', 'tickets.ticketType'])
                ->where('order_number', $orderNumber)
                ->firstOrFail();
            $this->orderNotificationService->sendPaymentConfirmedEmail($order);
        }

        unset($result['notify_tickets']);

        return $result;
    }
}
