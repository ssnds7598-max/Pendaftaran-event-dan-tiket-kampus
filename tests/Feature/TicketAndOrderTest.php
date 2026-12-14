<?php

namespace Tests\Feature;

use App\Mail\OrderRegisteredMail;
use App\Mail\TicketIssuedMail;
use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Services\MidtransService;
use App\Services\OrderNotificationService;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Tests\TestCase;

class TicketAndOrderTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $student;

    protected Event $event;

    protected TicketType $freeTicketType;

    protected TicketType $paidTicketType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin UINSI',
            'email' => 'admin@uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        $this->student = User::create([
            'name' => 'Fauzi Mahasiswa',
            'email' => 'fauzi@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'nim' => '2111102431001',
        ]);

        $category = Category::create([
            'name' => 'Seminar',
            'slug' => 'seminar',
            'is_active' => true,
        ]);

        $this->event = Event::create([
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'title' => 'Konferensi Teknologi UINSI 2026',
            'slug' => 'konferensi-teknologi-uinsi-2026',
            'description' => 'Konferensi teknologi tahunan mahasiswa.',
            'location_type' => 'offline',
            'location_name' => 'Auditorium Kampus 2',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(5),
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDays(9),
            'organizer_name' => 'DEMA UINSI',
            'status' => 'published',
        ]);

        $this->freeTicketType = TicketType::create([
            'event_id' => $this->event->id,
            'name' => 'Tiket Gratis Mahasiswa',
            'price' => 0,
            'quota' => 5,
            'remaining_quota' => 5,
            'max_tickets_per_order' => 1,
            'is_active' => true,
        ]);

        $this->paidTicketType = TicketType::create([
            'event_id' => $this->event->id,
            'name' => 'Tiket VIP Berbayar',
            'price' => 50000,
            'quota' => 10,
            'remaining_quota' => 10,
            'max_tickets_per_order' => 2,
            'is_active' => true,
        ]);
    }

    public function test_student_can_register_free_ticket_and_ticket_is_instantly_issued(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [
                $this->freeTicketType->id => 1,
            ],
        ]);

        // Expect redirect to ticket detail
        $this->assertDatabaseHas('orders', [
            'user_id' => $this->student->id,
            'event_id' => $this->event->id,
            'total_amount' => 0,
            'status' => 'paid',
        ]);

        $order = Order::where('user_id', $this->student->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals(1, $order->tickets()->count());

        $ticket = $order->tickets()->first();
        $this->assertEquals('valid', $ticket->status);
        $this->assertNotNull($ticket->qr_token);
        $this->assertStringStartsWith('TCK-', $ticket->ticket_code);

        // Check remaining quota decremented
        $this->assertEquals(4, $this->freeTicketType->fresh()->remaining_quota);

        $response->assertRedirect(route('student.tickets.show', $ticket->ticket_code));
        Mail::assertSent(TicketIssuedMail::class, function (TicketIssuedMail $mail) use ($order): bool {
            $this->assertStringContainsString('Unduh PDF tiket', $mail->render());

            return $mail->order->id === $order->id;
        });
    }

    public function test_student_cannot_register_free_ticket_twice_for_same_event(): void
    {
        Mail::fake();

        // First registration
        $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [
                $this->freeTicketType->id => 1,
            ],
        ]);

        // Second registration attempt
        $response = $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [
                $this->freeTicketType->id => 1,
            ],
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(1, Order::where('user_id', $this->student->id)->count());
        $this->assertEquals(4, $this->freeTicketType->fresh()->remaining_quota);
    }

    public function test_paid_order_creation_sets_status_pending_with_snap_token(): void
    {
        Mail::fake();
        $this->mockMidtransCheckout();

        $response = $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [
                $this->paidTicketType->id => 2,
            ],
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->student->id,
            'event_id' => $this->event->id,
            'total_amount' => 100000,
            'status' => 'pending',
        ]);

        $order = Order::where('user_id', $this->student->id)->first();
        $response->assertRedirect(route('student.orders.show', $order->id));
        $this->actingAs($this->student)
            ->get(route('student.orders.show', $order->id))
            ->assertOk()
            ->assertSee('Lanjutkan Pembayaran di Midtrans')
            ->assertDontSee('Simulator');

        // Tickets are NOT issued yet for pending order
        $this->assertEquals(0, $order->tickets()->count());

        // Quota is safely reserved
        $this->assertEquals(8, $this->paidTicketType->fresh()->remaining_quota);

        // Payment record exists with status pending and snap token
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'status' => 'pending',
            'amount' => 100000,
            'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/test-snap-token',
        ]);
        Mail::assertSent(OrderRegisteredMail::class, function (OrderRegisteredMail $mail) use ($order): bool {
            $renderedMail = $mail->render();
            $this->assertStringContainsString('Lanjutkan Pembayaran', $renderedMail);
            $this->assertStringContainsString('https://app.sandbox.midtrans.com/snap/v2/vtweb/test-snap-token', $renderedMail);

            return $mail->order->id === $order->id;
        });
    }

    public function test_payment_webhook_marks_order_paid_and_issues_tickets(): void
    {
        Mail::fake();
        $this->mockMidtransCheckout();

        // 1. Create pending order
        $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [
                $this->paidTicketType->id => 1,
            ],
        ]);

        $order = Order::where('user_id', $this->student->id)->first();
        $this->assertEquals('pending', $order->status);

        // 2. Simulate Midtrans Webhook Notification
        $serverKey = config('services.midtrans.server_key');
        $signature = hash('sha512', $order->order_number.'200'.'50000'.$serverKey);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '50000',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'TXN-MIDTRANS-TEST-001',
            'fraud_status' => 'accept',
        ];

        $webhookResponse = $this->postJson('/midtrans/webhook', $payload);
        $webhookResponse->assertStatus(200);

        // Verify order is paid
        $this->assertEquals('paid', $order->fresh()->status);

        // Verify digital ticket is issued
        $this->assertEquals(1, $order->fresh()->tickets()->count());
        $ticket = $order->fresh()->tickets()->first();
        $this->assertEquals('valid', $ticket->status);
        Mail::assertSent(TicketIssuedMail::class, fn (TicketIssuedMail $mail) => $mail->order->id === $order->id);
    }

    public function test_payment_webhook_is_idempotent_no_duplicate_tickets(): void
    {
        Mail::fake();
        $this->mockMidtransCheckout();

        // 1. Create pending order
        $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [
                $this->paidTicketType->id => 1,
            ],
        ]);

        $order = Order::where('user_id', $this->student->id)->first();
        $serverKey = config('services.midtrans.server_key');
        $signature = hash('sha512', $order->order_number.'200'.'50000'.$serverKey);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '50000',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'TXN-MIDTRANS-TEST-001',
        ];

        // First notification
        $this->postJson('/midtrans/webhook', $payload);
        $this->assertEquals(1, $order->fresh()->tickets()->count());

        // Repeated notification (retry / duplicate)
        $repeatResponse = $this->postJson('/midtrans/webhook', $payload);
        $repeatResponse->assertStatus(200);

        // Still only 1 ticket (idempotent)!
        $this->assertEquals(1, $order->fresh()->tickets()->count());
        Mail::assertSent(TicketIssuedMail::class, 1);
    }

    public function test_payment_webhook_rejects_an_invalid_signature(): void
    {
        Mail::fake();
        $this->mockMidtransCheckout();

        $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [$this->paidTicketType->id => 1],
        ]);

        $order = Order::where('user_id', $this->student->id)->firstOrFail();
        $response = $this->postJson('/midtrans/webhook', [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '50000',
            'signature_key' => str_repeat('0', 128),
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'TXN-MIDTRANS-INVALID',
        ]);

        $response->assertStatus(400);
        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(0, $order->fresh()->tickets()->count());
    }

    public function test_payment_webhook_rejects_malformed_signature_values(): void
    {
        $response = $this->postJson('/midtrans/webhook', [
            'order_id' => 'ORD-UNKNOWN',
            'status_code' => '200',
            'gross_amount' => '50000',
            'signature_key' => ['not-a-string'],
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ]);

        $response->assertStatus(400);
        $response->assertJsonPath('success', false);
    }

    public function test_payment_webhook_rejects_an_amount_that_does_not_match_the_order(): void
    {
        Mail::fake();
        $this->mockMidtransCheckout();

        $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [$this->paidTicketType->id => 1],
        ]);

        $order = Order::where('user_id', $this->student->id)->firstOrFail();
        $grossAmount = '1';
        $serverKey = config('services.midtrans.server_key');
        $response = $this->postJson('/midtrans/webhook', [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'signature_key' => hash('sha512', $order->order_number.'200'.$grossAmount.$serverKey),
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ]);

        $response->assertStatus(400);
        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(0, $order->fresh()->tickets()->count());
    }

    public function test_paid_order_requires_midtrans_credentials_and_has_no_simulator_fallback(): void
    {
        Mail::fake();
        config([
            'services.midtrans.server_key' => null,
            'services.midtrans.client_key' => null,
        ]);

        $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [$this->paidTicketType->id => 1],
        ])->assertSessionHas('error', 'Pembayaran belum tersedia. MIDTRANS_SERVER_KEY belum dikonfigurasi.');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, $this->paidTicketType->fresh()->remaining_quota);
        $this->get('/payment/simulator/ORD-UNKNOWN')->assertNotFound();
    }

    public function test_unconfigured_email_transport_does_not_undo_registration_and_shows_warning(): void
    {
        config(['mail.default' => 'misconfigured']);

        $response = $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [$this->freeTicketType->id => 1],
        ]);

        $response->assertSessionHas('warning', 'Pendaftaran berhasil, tetapi email konfirmasi gagal dikirim. Silakan periksa konfigurasi email atau hubungi admin.');
        $this->assertDatabaseHas('orders', [
            'user_id' => $this->student->id,
            'event_id' => $this->event->id,
            'status' => 'paid',
        ]);
    }

    public function test_student_can_download_their_ticket_as_pdf_but_not_another_students_ticket(): void
    {
        Mail::fake();

        $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [$this->freeTicketType->id => 1],
        ]);

        $ticket = Ticket::where('user_id', $this->student->id)->firstOrFail();
        $this->actingAs($this->student)
            ->get(route('student.tickets.pdf', $ticket->ticket_code))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $otherStudent = User::create([
            'name' => 'Mahasiswa Lain',
            'email' => 'other@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'nim' => '2111102431003',
        ]);

        $this->actingAs($otherStudent)
            ->get(route('student.tickets.pdf', $ticket->ticket_code))
            ->assertNotFound();
    }

    public function test_event_price_helpers_ignore_inactive_ticket_types(): void
    {
        $this->paidTicketType->update(['is_active' => false]);
        TicketType::create([
            'event_id' => $this->event->id,
            'name' => 'Tiket lama',
            'price' => 10000,
            'quota' => 10,
            'remaining_quota' => 10,
            'is_active' => false,
        ]);

        $this->assertTrue($this->event->isFree());
        $this->assertSame(0, $this->event->lowestPrice());
    }

    public function test_ticket_quota_is_strictly_enforced(): void
    {
        Mail::fake();

        // Set quota to 1
        $this->freeTicketType->update(['remaining_quota' => 1, 'quota' => 1]);

        // Student 1 registers
        $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [$this->freeTicketType->id => 1],
        ]);

        $this->assertEquals(0, $this->freeTicketType->fresh()->remaining_quota);

        // Student 2 tries to register
        $student2 = User::create([
            'name' => 'Student 2',
            'email' => 'student2@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'nim' => '2111102431002',
        ]);

        $response = $this->actingAs($student2)->post("/events/{$this->event->slug}/order", [
            'event_id' => $this->event->id,
            'tickets' => [$this->freeTicketType->id => 1],
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(0, $this->freeTicketType->fresh()->remaining_quota);
        $this->assertEquals(0, Order::where('user_id', $student2->id)->count());
    }

    public function test_ticket_quota_never_oversells_during_a_burst_of_100_claims(): void
    {
        Mail::fake();
        $this->mockMidtransCheckout();
        $this->paidTicketType->update([
            'quota' => 5,
            'remaining_quota' => 5,
            'max_tickets_per_order' => 1,
        ]);
        $acceptedClaims = 0;

        for ($claim = 0; $claim < 100; $claim++) {
            $response = $this->actingAs($this->student)->post("/events/{$this->event->slug}/order", [
                'event_id' => $this->event->id,
                'tickets' => [$this->paidTicketType->id => 1],
            ]);

            $response->assertRedirect();

            if ($response->getSession()->has('error')) {
                continue;
            }

            $acceptedClaims++;
        }

        $this->assertSame(5, $acceptedClaims);
        $this->assertSame(0, $this->paidTicketType->fresh()->remaining_quota);
        $this->assertSame(5, Order::where('event_id', $this->event->id)->count());
        $this->assertSame(5, (int) OrderItem::whereIn(
            'order_id',
            Order::where('event_id', $this->event->id)->select('id')
        )->sum('quantity'));
        Mail::assertSent(OrderRegisteredMail::class, 5);
    }

    private function mockMidtransCheckout(): void
    {
        config([
            'services.midtrans.server_key' => 'test-midtrans-server-key',
            'services.midtrans.client_key' => 'test-midtrans-client-key',
            'services.midtrans.is_production' => false,
        ]);

        $midtransService = Mockery::mock(MidtransService::class, [
            app(TicketService::class),
            app(OrderNotificationService::class),
        ])->makePartial();

        $midtransService->shouldReceive('createSnapTransaction')
            ->andReturn([
                'token' => 'test-snap-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/test-snap-token',
            ]);

        $this->app->instance(MidtransService::class, $midtransService);
    }
}
