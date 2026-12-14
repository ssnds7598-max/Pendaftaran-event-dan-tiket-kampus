<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Order;
use App\Models\Payment;
use App\Models\TicketType;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    protected TicketService $ticketService;

    protected MidtransService $midtransService;

    public function __construct(TicketService $ticketService, MidtransService $midtransService)
    {
        $this->ticketService = $ticketService;
        $this->midtransService = $midtransService;
    }

    /**
     * Generate unique order number
     */
    public function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-'.date('Ymd').'-'.strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    /**
     * Create order with concurrency-safe ticket locking
     *
     * @param  array<int, int>  $items  Format: [ticket_type_id => quantity]
     */
    public function createOrder(User $user, Event $event, array $items, ?string $notes = null): Order
    {
        if (! $event->isRegistrationOpen()) {
            throw new Exception('Pendaftaran untuk event ini sedang ditutup atau belum dibuka.');
        }

        $order = DB::transaction(function () use ($user, $event, $items, $notes) {
            $totalAmount = 0;
            $orderItemsData = [];

            foreach ($items as $ticketTypeId => $qty) {
                $quantity = (int) $qty;
                if ($quantity <= 0) {
                    continue;
                }

                /** @var TicketType $ticketType */
                $ticketType = TicketType::where('id', $ticketTypeId)
                    ->where('event_id', $event->id)
                    ->lockForUpdate() // Concurrency safe!
                    ->first();

                if (! $ticketType || ! $ticketType->is_active) {
                    throw new Exception('Jenis tiket tidak ditemukan atau sudah tidak aktif.');
                }

                if ($ticketType->remaining_quota < $quantity) {
                    throw new Exception("Kuota tiket '{$ticketType->name}' tidak mencukupi (sisa: {$ticketType->remaining_quota}).");
                }

                if ($quantity > $ticketType->max_tickets_per_order) {
                    throw new Exception("Maksimal pemesanan tiket '{$ticketType->name}' adalah {$ticketType->max_tickets_per_order} tiket.");
                }

                // Check if user already registered for free ticket for this event
                if ($ticketType->isFree()) {
                    $alreadyRegistered = Order::where('user_id', $user->id)
                        ->where('event_id', $event->id)
                        ->whereIn('status', ['paid', 'pending'])
                        ->exists();

                    if ($alreadyRegistered) {
                        throw new Exception('Anda sudah terdaftar pada event ini. Setiap mahasiswa hanya dapat mendaftar 1 kali untuk tiket gratis.');
                    }
                }

                $reserved = TicketType::whereKey($ticketType->id)
                    ->where('remaining_quota', '>=', $quantity)
                    ->decrement('remaining_quota', $quantity);

                if ($reserved !== 1) {
                    throw new Exception("Kuota tiket '{$ticketType->name}' tidak mencukupi.");
                }

                $subtotal = $ticketType->price * $quantity;
                $totalAmount += $subtotal;

                $orderItemsData[] = [
                    'ticket_type_id' => $ticketType->id,
                    'quantity' => $quantity,
                    'unit_price' => $ticketType->price,
                    'subtotal' => $subtotal,
                ];
            }

            if (empty($orderItemsData)) {
                throw new Exception('Silakan pilih minimal 1 tiket untuk melanjutkan pemesanan.');
            }

            // Create Order
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'event_id' => $event->id,
                'total_amount' => $totalAmount,
                'status' => $totalAmount === 0 ? 'paid' : 'pending',
                'expires_at' => $totalAmount === 0 ? null : now()->addHours(2),
                'notes' => $notes,
            ]);

            // Create Order Items
            foreach ($orderItemsData as $itemData) {
                $order->items()->create($itemData);
            }

            // Handle Free vs Paid Order
            if ($totalAmount === 0) {
                // Free Registration
                Payment::create([
                    'order_id' => $order->id,
                    'payment_reference' => 'FREE-'.strtoupper(Str::random(10)),
                    'payment_method' => 'free',
                    'amount' => 0,
                    'status' => 'success',
                    'paid_at' => now(),
                ]);

                // Immediately issue digital tickets
                $this->ticketService->issueTicketsForOrder($order);

                ActivityLog::record(
                    'free_registration',
                    "Pendaftaran gratis berhasil untuk event '{$event->title}'",
                    ['order_number' => $order->order_number],
                    $user->id
                );
            } else {
                // Paid Order: generate Snap token
                $snapResult = $this->midtransService->createSnapTransaction($order);

                Payment::create([
                    'order_id' => $order->id,
                    'payment_reference' => 'MID-'.$order->order_number,
                    'payment_method' => 'midtrans_pending',
                    'amount' => $totalAmount,
                    'status' => 'pending',
                    'snap_token' => $snapResult['token'],
                    'payment_url' => $snapResult['redirect_url'],
                ]);

                ActivityLog::record(
                    'order_created',
                    "Pemesanan tiket berbayar {$order->formatted_total} untuk event '{$event->title}'",
                    ['order_number' => $order->order_number],
                    $user->id
                );
            }

            return $order->fresh(['items.ticketType', 'payment', 'tickets', 'event']);
        }, attempts: 5);

        return $order;
    }
}
