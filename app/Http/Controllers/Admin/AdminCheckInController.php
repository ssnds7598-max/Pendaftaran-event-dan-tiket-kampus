<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\Event;
use App\Services\CheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCheckInController extends Controller
{
    protected CheckInService $checkInService;

    public function __construct(CheckInService $checkInService)
    {
        $this->checkInService = $checkInService;
    }

    public function index(): View
    {
        $events = Event::published()->orderBy('start_date', 'asc')->get();
        $recentCheckIns = CheckIn::with(['ticket.user', 'ticket.ticketType', 'event', 'scannedByUser'])
            ->orderBy('check_in_time', 'desc')
            ->take(8)
            ->get();

        return view('admin.check-in.scanner', compact('events', 'recentCheckIns'));
    }

    /**
     * Process Scan via AJAX / Form POST
     */
    public function scan(Request $request): JsonResponse
    {
        $request->validate([
            'qr_token' => ['required', 'string'],
            'event_id' => ['nullable', 'exists:events,id'],
        ]);

        $qrToken = $request->qr_token;
        $eventId = $request->filled('event_id') ? (int) $request->event_id : null;

        $result = $this->checkInService->validateAndCheckIn($qrToken, $eventId, auth()->user());

        // Transform ticket data for clean JSON response
        if (isset($result['ticket']) && $result['ticket']) {
            $t = $result['ticket'];
            $result['ticket_data'] = [
                'ticket_code' => $t->ticket_code,
                'student_name' => $t->user->name,
                'nim' => $t->user->nim,
                'faculty' => $t->user->faculty,
                'study_program' => $t->user->study_program,
                'event_title' => $t->event->title,
                'ticket_type' => $t->ticketType->name,
                'status' => $t->status,
                'check_in_time' => (isset($result['check_in']) && $result['check_in']) ? $result['check_in']->check_in_time->translatedFormat('d M Y, H:i:s') : null,
            ];
            unset($result['ticket']);
            if (isset($result['check_in'])) {
                unset($result['check_in']);
            }
        }

        return response()->json($result);
    }

    /**
     * Check-in logs
     */
    public function logs(Request $request): View
    {
        $query = CheckIn::with(['ticket.user', 'ticket.ticketType', 'event', 'scannedByUser']);

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('search')) {
            $keyword = '%' . $request->search . '%';
            $query->whereHas('ticket.user', function ($uq) use ($keyword) {
                $uq->where('name', 'like', $keyword)
                    ->orWhere('nim', 'like', $keyword);
            })->orWhereHas('ticket', function ($tq) use ($keyword) {
                $tq->where('ticket_code', 'like', $keyword);
            });
        }

        $checkIns = $query->orderBy('check_in_time', 'desc')->paginate(15)->withQueryString();
        $events = Event::orderBy('title', 'asc')->get();

        return view('admin.check-in.logs', compact('checkIns', 'events'));
    }
}
