<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Services\CheckInService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class QrCheckInValidationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $student;
    protected Event $event1;
    protected Event $event2;
    protected Ticket $validTicket;
    protected CheckInService $checkInService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->checkInService = app(CheckInService::class);

        $this->admin = User::create([
            'name' => 'Admin Panitia',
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
            'faculty' => 'FTIK',
        ]);

        $category = Category::create([
            'name' => 'Seminar',
            'slug' => 'seminar',
            'is_active' => true,
        ]);

        $this->event1 = Event::create([
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'title' => 'Event A: Tech Summit',
            'slug' => 'event-a-tech-summit',
            'description' => 'Event A.',
            'location_type' => 'offline',
            'location_name' => 'Auditorium 22 Dzulhijjah',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(2)->addHours(4),
            'organizer_name' => 'DEMA',
            'status' => 'published',
        ]);

        $this->event2 = Event::create([
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'title' => 'Event B: MTQ Kampus',
            'slug' => 'event-b-mtq-kampus',
            'description' => 'Event B.',
            'location_type' => 'offline',
            'location_name' => 'Masjid Kampus',
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(3)->addHours(4),
            'organizer_name' => 'LPTQ',
            'status' => 'published',
        ]);

        $ticketType = TicketType::create([
            'event_id' => $this->event1->id,
            'name' => 'Free Pass',
            'price' => 0,
            'quota' => 50,
            'remaining_quota' => 49,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_number' => 'ORD-TEST-001',
            'user_id' => $this->student->id,
            'event_id' => $this->event1->id,
            'total_amount' => 0,
            'status' => 'paid',
        ]);

        $this->validTicket = Ticket::create([
            'ticket_code' => 'TCK-TEST-001',
            'order_id' => $order->id,
            'ticket_type_id' => $ticketType->id,
            'event_id' => $this->event1->id,
            'user_id' => $this->student->id,
            'qr_token' => 'QR-TOKEN-VALID-12345',
            'status' => 'valid',
        ]);
    }

    public function test_admin_can_scan_valid_ticket_and_receives_success(): void
    {
        $response = $this->actingAs($this->admin)->postJson('/admin/scanner/validate', [
            'qr_token' => $this->validTicket->qr_token,
            'event_id' => $this->event1->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'SUCCESS',
            'title' => 'Check-in Berhasil',
        ]);

        $this->assertEquals('used', $this->validTicket->fresh()->status);
        $this->assertDatabaseHas('check_ins', [
            'ticket_id' => $this->validTicket->id,
            'event_id' => $this->event1->id,
            'scanned_by' => $this->admin->id,
        ]);
    }

    public function test_admin_scanning_used_ticket_receives_already_used(): void
    {
        // 1. First scan
        $this->actingAs($this->admin)->postJson('/admin/scanner/validate', [
            'qr_token' => $this->validTicket->qr_token,
            'event_id' => $this->event1->id,
        ]);

        // 2. Second scan
        $response = $this->actingAs($this->admin)->postJson('/admin/scanner/validate', [
            'qr_token' => $this->validTicket->qr_token,
            'event_id' => $this->event1->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'ALREADY USED',
            'title' => 'Tiket Sudah Digunakan',
        ]);

        // Only 1 check-in record exists
        $this->assertEquals(1, CheckIn::where('ticket_id', $this->validTicket->id)->count());
    }

    public function test_scanning_fake_or_unregistered_token_receives_invalid(): void
    {
        $response = $this->actingAs($this->admin)->postJson('/admin/scanner/validate', [
            'qr_token' => 'FAKE-NONEXISTENT-TOKEN',
            'event_id' => $this->event1->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'INVALID',
            'title' => 'Tiket Tidak Ditemukan',
        ]);
    }

    public function test_scanning_ticket_for_wrong_event_receives_invalid(): void
    {
        // Ticket belongs to event1, but scanned in event2 context
        $response = $this->actingAs($this->admin)->postJson('/admin/scanner/validate', [
            'qr_token' => $this->validTicket->qr_token,
            'event_id' => $this->event2->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'INVALID',
            'title' => 'Event Tidak Sesuai',
        ]);

        // Ticket remains valid for its actual event
        $this->assertEquals('valid', $this->validTicket->fresh()->status);
    }

    public function test_service_level_concurrency_safe_check_in(): void
    {
        $res1 = $this->checkInService->validateAndCheckIn($this->validTicket->qr_token, $this->event1->id, $this->admin);
        $this->assertEquals('SUCCESS', $res1['status']);

        $res2 = $this->checkInService->validateAndCheckIn($this->validTicket->qr_token, $this->event1->id, $this->admin);
        $this->assertEquals('ALREADY USED', $res2['status']);
    }
}
