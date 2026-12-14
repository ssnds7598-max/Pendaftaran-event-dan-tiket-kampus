<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\EventSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EventManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $student;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        $this->student = User::create([
            'name' => 'Student Test',
            'email' => 'student@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'nim' => '2111102431050',
        ]);

        $this->category = Category::create([
            'name' => 'Seminar & Webinar',
            'slug' => 'seminar-webinar',
            'is_active' => true,
        ]);
    }

    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('EventKampus');
        $response->assertSee('UINSI');
    }

    public function test_sample_events_cover_all_requested_categories_without_duplicates(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(EventSeeder::class);
        $this->seed(EventSeeder::class);

        $additionalEventSlugs = [
            'kajian-adab-amanah-ruang-digital-2026',
            'seminar-islam-etika-kecerdasan-buatan-2026',
            'seminar-sistem-informasi-layanan-digital-2026',
            'workshop-analisis-data-dashboard-2026',
            'lomba-karya-tulis-ilmiah-uinsi-2026',
            'business-plan-competition-wirausaha-muda-2026',
            'liga-futsal-antar-fakultas-uinsi-2026',
            'uinsi-esports-championship-mobile-legends-2026',
            'uinsi-career-internship-fair-2026',
            'expo-inovasi-kewirausahaan-mahasiswa-2026',
        ];

        $this->assertSame(10, Event::whereIn('slug', $additionalEventSlugs)->count());
        $this->assertDatabaseHas('categories', ['slug' => 'sistem-informasi-teknologi']);

        $eventCategories = [
            'kajian-adab-amanah-ruang-digital-2026' => 'seni-budaya-keislaman',
            'seminar-islam-etika-kecerdasan-buatan-2026' => 'seni-budaya-keislaman',
            'seminar-sistem-informasi-layanan-digital-2026' => 'sistem-informasi-teknologi',
            'workshop-analisis-data-dashboard-2026' => 'sistem-informasi-teknologi',
            'lomba-karya-tulis-ilmiah-uinsi-2026' => 'kompetisi-lomba',
            'business-plan-competition-wirausaha-muda-2026' => 'kompetisi-lomba',
            'liga-futsal-antar-fakultas-uinsi-2026' => 'olahraga-esport',
            'uinsi-esports-championship-mobile-legends-2026' => 'olahraga-esport',
            'uinsi-career-internship-fair-2026' => 'expo-job-fair',
            'expo-inovasi-kewirausahaan-mahasiswa-2026' => 'expo-job-fair',
        ];

        foreach ($eventCategories as $eventSlug => $categorySlug) {
            $this->assertDatabaseHas('events', [
                'slug' => $eventSlug,
                'category_id' => Category::where('slug', $categorySlug)->value('id'),
            ]);
        }

        $this->assertSame(
            10,
            TicketType::whereIn('event_id', Event::whereIn('slug', $additionalEventSlugs)->select('id'))->count()
        );
    }

    public function test_new_sample_events_are_visible_through_their_category_filters(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(EventSeeder::class);

        $this->get('/explore?category=kompetisi-lomba')
            ->assertOk()
            ->assertSee('Lomba Karya Tulis Ilmiah Mahasiswa UINSI 2026')
            ->assertSee('Business Plan Competition: Wirausaha Muda Berdaya')
            ->assertSee('images.unsplash.com/photo-1455390582262-044cdead277a')
            ->assertSee('images.unsplash.com/photo-1556761175-b413da4baf72');

        $this->get('/explore?category=olahraga-esport')
            ->assertOk()
            ->assertSee('Liga Futsal Antar Fakultas UINSI 2026')
            ->assertSee('UINSI Esports Championship: Mobile Legends')
            ->assertSee('images.unsplash.com/photo-1574629810360-7efbbe195018')
            ->assertSee('images.unsplash.com/photo-1542751371-adc38448a05e');

        $this->get('/explore?category=expo-job-fair')
            ->assertOk()
            ->assertSee('UINSI Career & Internship Fair 2026')
            ->assertSee('Expo Inovasi dan Kewirausahaan Mahasiswa')
            ->assertSee('images.unsplash.com/photo-1521737711867-e3b97375f902')
            ->assertSee('images.unsplash.com/photo-1497366754035-f200968a6e72');

        $this->get('/events/liga-futsal-antar-fakultas-uinsi-2026')
            ->assertOk()
            ->assertSee('images.unsplash.com/photo-1574629810360-7efbbe195018');
    }

    public function test_explore_page_shows_events_and_filters(): void
    {
        Event::create([
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'title' => 'Webinar AI Nasional 2026',
            'slug' => 'webinar-ai-nasional-2026',
            'description' => 'Diskusi AI di kampus UINSI Samarinda.',
            'poster' => 'posters/webinar-ai.jpg',
            'location_type' => 'online',
            'location_name' => 'Zoom Meeting',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5)->addHours(3),
            'organizer_name' => 'Panitia AI',
            'status' => 'published',
        ]);

        $response = $this->get('/explore?search=Webinar');
        $response->assertStatus(200);
        $response->assertSee('Webinar AI Nasional 2026');
        $response->assertSee('storage/posters/webinar-ai.jpg', false);

        $responseCategory = $this->get('/explore?category=seminar-webinar');
        $responseCategory->assertStatus(200);
        $responseCategory->assertSee('Webinar AI Nasional 2026');
    }

    public function test_event_detail_page_can_be_viewed(): void
    {
        $event = Event::create([
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'title' => 'Workshop UI/UX Design',
            'slug' => 'workshop-uiux-design',
            'description' => 'Pelatihan desain antarmuka modern.',
            'location_type' => 'offline',
            'location_name' => 'Lab Komputer Kampus 2',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(4),
            'organizer_name' => 'HMPS TI',
            'status' => 'published',
        ]);

        TicketType::create([
            'event_id' => $event->id,
            'name' => 'Free Pass Mahasiswa',
            'price' => 0,
            'quota' => 50,
            'remaining_quota' => 50,
            'is_active' => true,
        ]);

        $response = $this->get("/events/{$event->slug}");
        $response->assertStatus(200);
        $response->assertSee('Workshop UI/UX Design');
        $response->assertSee('Free Pass Mahasiswa');
    }

    public function test_admin_can_create_event_with_ticket_types(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/events', [
            'category_id' => $this->category->id,
            'title' => 'Lomba Karya Tulis Ilmiah 2026',
            'description' => 'Kompetisi riset tingkat mahasiswa se-Kalimantan Timur.',
            'short_description' => 'Lomba karya ilmiah mahasiswa.',
            'location_type' => 'offline',
            'location_name' => 'Auditorium 22 Dzulhijjah',
            'start_date' => now()->addDays(15)->format('Y-m-d H:i:s'),
            'end_date' => now()->addDays(15)->addHours(8)->format('Y-m-d H:i:s'),
            'organizer_name' => 'DEMA UINSI',
            'status' => 'published',
            'is_featured' => 1,
            'ticket_types' => [
                [
                    'name' => 'Peserta Gratis',
                    'price' => 0,
                    'quota' => 100,
                    'max_tickets_per_order' => 1,
                ],
                [
                    'name' => 'Delegasi Berbayar',
                    'price' => 25000,
                    'quota' => 50,
                    'max_tickets_per_order' => 2,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', [
            'title' => 'Lomba Karya Tulis Ilmiah 2026',
            'organizer_name' => 'DEMA UINSI',
        ]);

        $this->assertDatabaseHas('ticket_types', [
            'name' => 'Peserta Gratis',
            'price' => 0,
            'quota' => 100,
        ]);
        $this->assertDatabaseHas('ticket_types', [
            'name' => 'Delegasi Berbayar',
            'price' => 25000,
            'quota' => 50,
        ]);
    }

    public function test_admin_can_update_event(): void
    {
        $event = Event::create([
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'title' => 'Judul Sebelum Diedit',
            'slug' => 'judul-sebelum-diedit',
            'description' => 'Deskripsi event.',
            'location_type' => 'offline',
            'location_name' => 'Gedung A',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5)->addHours(2),
            'organizer_name' => 'Panitia',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/events/{$event->id}", [
            'category_id' => $this->category->id,
            'title' => 'Judul Setelah Diperbarui',
            'description' => 'Deskripsi event baru.',
            'location_type' => 'online',
            'location_name' => 'Zoom',
            'start_date' => now()->addDays(6)->format('Y-m-d H:i:s'),
            'end_date' => now()->addDays(6)->addHours(2)->format('Y-m-d H:i:s'),
            'organizer_name' => 'Panitia Baru',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Judul Setelah Diperbarui',
            'status' => 'published',
        ]);
    }

    public function test_admin_can_delete_event(): void
    {
        $event = Event::create([
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'title' => 'Event Akan Dihapus',
            'slug' => 'event-akan-dihapus',
            'description' => 'Deskripsi.',
            'location_type' => 'offline',
            'location_name' => 'Gedung B',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5)->addHours(2),
            'organizer_name' => 'Panitia',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/events/{$event->id}");
        $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_student_cannot_create_event(): void
    {
        $response = $this->actingAs($this->student)->post('/admin/events', [
            'category_id' => $this->category->id,
            'title' => 'Event Ilegal Mahasiswa',
            'description' => 'Deskripsi.',
            'location_type' => 'offline',
            'location_name' => 'Lab',
            'start_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'end_date' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i:s'),
            'organizer_name' => 'Hacker',
            'status' => 'published',
        ]);

        $response->assertStatus(403);
    }
}
