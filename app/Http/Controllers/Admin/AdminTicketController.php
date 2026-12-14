<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTicketController extends Controller
{
    public function index(Request $request): View
    {
        $query = TicketType::with('event')->withCount('tickets');

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('search')) {
            $keyword = '%' . $request->search . '%';
            $query->where('name', 'like', $keyword)
                ->orWhereHas('event', function ($eq) use ($keyword) {
                    $eq->where('title', 'like', $keyword);
                });
        }

        $ticketTypes = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();
        $events = Event::orderBy('title', 'asc')->get();

        return view('admin.tickets.index', compact('ticketTypes', 'events'));
    }

    public function update(Request $request, TicketType $ticketType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:' . ($ticketType->quota - $ticketType->remaining_quota)],
            'max_tickets_per_order' => ['required', 'integer', 'min:1', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $soldCount = $ticketType->quota - $ticketType->remaining_quota;
        $newRemainingQuota = $validated['quota'] - $soldCount;

        $ticketType->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'quota' => $validated['quota'],
            'remaining_quota' => max(0, $newRemainingQuota),
            'max_tickets_per_order' => $validated['max_tickets_per_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('ticket_type_updated', "Admin memperbarui jenis tiket '{$ticketType->name}' pada event {$ticketType->event->title}", null, auth()->id());

        return back()->with('success', "Jenis tiket '{$ticketType->name}' berhasil diperbarui.");
    }
}
