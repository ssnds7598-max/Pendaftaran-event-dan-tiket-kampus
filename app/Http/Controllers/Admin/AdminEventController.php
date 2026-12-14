<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminEventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::with(['category', 'ticketTypes'])->withCount('tickets');

        if ($request->filled('search')) {
            $keyword = '%' . $request->search . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', $keyword)
                    ->orWhere('organizer_name', 'like', $keyword)
                    ->orWhere('location_name', 'like', $keyword);
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.events.index', compact('events', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.events.create', compact('categories'));
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated) {
            $posterPath = null;
            if ($request->hasFile('poster')) {
                $posterPath = $request->file('poster')->store('posters', 'public');
            }

            $event = Event::create([
                'category_id' => $validated['category_id'],
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),
                'description' => $validated['description'],
                'short_description' => $validated['short_description'] ?? null,
                'poster' => $posterPath,
                'location_type' => $validated['location_type'],
                'location_name' => $validated['location_name'],
                'location_address' => $validated['location_address'] ?? null,
                'maps_url' => $validated['maps_url'] ?? null,
                'meeting_link' => $validated['meeting_link'] ?? null,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'registration_start' => $validated['registration_start'] ?? null,
                'registration_end' => $validated['registration_end'] ?? null,
                'organizer_name' => $validated['organizer_name'],
                'organizer_contact' => $validated['organizer_contact'] ?? null,
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
            ]);

            // Create Ticket Types
            if ($request->filled('ticket_types')) {
                foreach ($request->ticket_types as $tt) {
                    if (empty($tt['name'])) continue;
                    $quota = (int) ($tt['quota'] ?? 50);
                    $price = (int) ($tt['price'] ?? 0);

                    TicketType::create([
                        'event_id' => $event->id,
                        'name' => $tt['name'],
                        'description' => $tt['description'] ?? null,
                        'price' => $price,
                        'quota' => $quota,
                        'remaining_quota' => $quota,
                        'max_tickets_per_order' => (int) ($tt['max_tickets_per_order'] ?? 1),
                        'is_active' => true,
                    ]);
                }
            } else {
                // Default free ticket type if none provided
                TicketType::create([
                    'event_id' => $event->id,
                    'name' => 'Tiket Masuk Mahasiswa (Gratis)',
                    'price' => 0,
                    'quota' => 100,
                    'remaining_quota' => 100,
                    'max_tickets_per_order' => 1,
                    'is_active' => true,
                ]);
            }

            ActivityLog::record('event_created', "Admin membuat event baru '{$event->title}'", null, auth()->id());
        });

        return redirect()->route('admin.events.index')->with('success', 'Event kampus baru berhasil dibuat dan disimpan!');
    }

    public function edit(Event $event): View
    {
        $categories = Category::all();
        $event->load('ticketTypes');

        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $event, $validated) {
            $data = [
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'short_description' => $validated['short_description'] ?? null,
                'location_type' => $validated['location_type'],
                'location_name' => $validated['location_name'],
                'location_address' => $validated['location_address'] ?? null,
                'maps_url' => $validated['maps_url'] ?? null,
                'meeting_link' => $validated['meeting_link'] ?? null,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'registration_start' => $validated['registration_start'] ?? null,
                'registration_end' => $validated['registration_end'] ?? null,
                'organizer_name' => $validated['organizer_name'],
                'organizer_contact' => $validated['organizer_contact'] ?? null,
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
            ];

            if ($request->hasFile('poster')) {
                if ($event->poster) {
                    Storage::disk('public')->delete($event->poster);
                }
                $data['poster'] = $request->file('poster')->store('posters', 'public');
            }

            $event->update($data);

            // Update or add ticket types
            if ($request->filled('ticket_types')) {
                foreach ($request->ticket_types as $tt) {
                    if (empty($tt['name'])) continue;

                    if (!empty($tt['id'])) {
                        $ticketType = TicketType::where('id', $tt['id'])->where('event_id', $event->id)->first();
                        if ($ticketType) {
                            $quotaDiff = (int)$tt['quota'] - $ticketType->quota;
                            $ticketType->update([
                                'name' => $tt['name'],
                                'price' => (int) $tt['price'],
                                'quota' => (int) $tt['quota'],
                                'remaining_quota' => max(0, $ticketType->remaining_quota + $quotaDiff),
                                'max_tickets_per_order' => (int) ($tt['max_tickets_per_order'] ?? 1),
                            ]);
                        }
                    } else {
                        $quota = (int) ($tt['quota'] ?? 50);
                        TicketType::create([
                            'event_id' => $event->id,
                            'name' => $tt['name'],
                            'price' => (int) ($tt['price'] ?? 0),
                            'quota' => $quota,
                            'remaining_quota' => $quota,
                            'max_tickets_per_order' => (int) ($tt['max_tickets_per_order'] ?? 1),
                            'is_active' => true,
                        ]);
                    }
                }
            }

            ActivityLog::record('event_updated', "Admin memperbarui data event '{$event->title}'", null, auth()->id());
        });

        return redirect()->route('admin.events.index')->with('success', 'Data event berhasil diperbarui!');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $title = $event->title;
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }
        $event->delete();

        ActivityLog::record('event_deleted', "Admin menghapus event '{$title}'", null, auth()->id());

        return redirect()->route('admin.events.index')->with('success', "Event '{$title}' berhasil dihapus.");
    }

    public function participants(Event $event, Request $request): View
    {
        $query = Ticket::with(['user', 'ticketType', 'checkIn.scannedByUser', 'order'])
            ->where('event_id', $event->id);

        if ($request->filled('search')) {
            $keyword = '%' . $request->search . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('ticket_code', 'like', $keyword)
                    ->orWhereHas('user', function ($uq) use ($keyword) {
                        $uq->where('name', 'like', $keyword)
                            ->orWhere('nim', 'like', $keyword)
                            ->orWhere('email', 'like', $keyword);
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $totalRegistered = Ticket::where('event_id', $event->id)->count();
        $totalCheckedIn = Ticket::where('event_id', $event->id)->where('status', 'used')->count();

        return view('admin.events.participants', compact('event', 'tickets', 'totalRegistered', 'totalCheckedIn'));
    }
}
