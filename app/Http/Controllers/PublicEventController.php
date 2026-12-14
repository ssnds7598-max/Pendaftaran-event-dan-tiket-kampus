<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use App\Services\OrderNotificationService;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    /**
     * Landing Page
     */
    public function index(): View
    {
        $featuredEvents = Event::with(['category', 'ticketTypes'])
            ->published()
            ->featured()
            ->upcoming()
            ->take(3)
            ->get();

        $upcomingEvents = Event::with(['category', 'ticketTypes'])
            ->published()
            ->upcoming()
            ->take(6)
            ->get();

        $categories = Category::where('is_active', true)
            ->withCount(['events' => fn ($q) => $q->published()])
            ->get();

        $stats = [
            'events_count' => Event::published()->count(),
            'categories_count' => Category::where('is_active', true)->count(),
            'students_count' => User::where('role', 'student')->count(),
            'tickets_issued' => Ticket::where('status', 'valid')->orWhere('status', 'used')->count(),
        ];

        return view('public.landing', compact('featuredEvents', 'upcomingEvents', 'categories', 'stats'));
    }

    /**
     * Explore Events with Search and Filters
     */
    public function explore(Request $request): View
    {
        $query = Event::with(['category', 'ticketTypes'])->published();

        // Search Keyword
        if ($request->filled('search')) {
            $keyword = '%'.$request->search.'%';
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', $keyword)
                    ->orWhere('short_description', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword)
                    ->orWhere('organizer_name', 'like', $keyword)
                    ->orWhere('location_name', 'like', $keyword);
            });
        }

        // Category Filter
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Price Filter (free / paid)
        if ($request->filled('price_type')) {
            if ($request->price_type === 'free') {
                $query->whereHas('ticketTypes', function ($q) {
                    $q->where('price', 0);
                });
            } elseif ($request->price_type === 'paid') {
                $query->whereHas('ticketTypes', function ($q) {
                    $q->where('price', '>', 0);
                });
            }
        }

        // Location Type (offline, online, hybrid)
        if ($request->filled('location_type')) {
            $query->where('location_type', $request->location_type);
        }

        // Date Filter
        if ($request->filled('date')) {
            if ($request->date === 'today') {
                $query->whereDate('start_date', today());
            } elseif ($request->date === 'this_week') {
                $query->whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($request->date === 'this_month') {
                $query->whereMonth('start_date', now()->month)->whereYear('start_date', now()->year);
            }
        }

        // Sorting
        $sort = $request->get('sort', 'upcoming');
        if ($sort === 'latest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'alphabetical') {
            $query->orderBy('title', 'asc');
        } else {
            $query->orderBy('start_date', 'asc');
        }

        $events = $query->paginate(9)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('public.explore', compact('events', 'categories'));
    }

    /**
     * Categories Page
     */
    public function categories(): View
    {
        $categories = Category::where('is_active', true)
            ->withCount(['events' => fn ($q) => $q->published()])
            ->get();

        return view('public.categories', compact('categories'));
    }

    /**
     * Event Detail Page
     */
    public function show(string $slug): View
    {
        $event = Event::with(['category', 'organizer', 'ticketTypes' => function ($q) {
            $q->where('is_active', true)->orderBy('price', 'asc');
        }])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedEvents = Event::with(['category', 'ticketTypes'])
            ->published()
            ->where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->take(3)
            ->get();

        $userAlreadyRegistered = auth()->check()
            ? Order::where('user_id', auth()->id())
                ->where('event_id', $event->id)
                ->whereIn('status', ['paid', 'pending'])
                ->first()
            : null;

        return view('public.detail', compact('event', 'relatedEvents', 'userAlreadyRegistered'));
    }

    /**
     * Submit Registration / Order
     */
    public function order(
        OrderRequest $request,
        string $slug,
        OrderService $orderService,
        OrderNotificationService $orderNotificationService,
    ): RedirectResponse {
        $event = Event::where('slug', $slug)->firstOrFail();
        $user = auth()->user();

        try {
            $ticketInputs = $request->tickets; // [ticket_type_id => quantity]
            $order = $orderService->createOrder($user, $event, $ticketInputs, $request->notes);
            $emailSent = $orderNotificationService->sendRegistrationEmail($order);
            $flash = [
                'success' => $order->isPaid()
                    ? 'Pendaftaran berhasil! Tiket digital Anda telah diterbitkan dengan QR Code unik.'
                    : 'Pesanan tiket berhasil dibuat. Silakan selesaikan pembayaran sebelum batas waktu berakhir.',
            ];

            if ($order->isPaid()) {
                $redirect = redirect()->route('student.tickets.show', $order->tickets->first()->ticket_code);
            } else {
                $redirect = redirect()->route('student.orders.show', $order->id);
            }

            if (! $emailSent) {
                $flash['warning'] = 'Pendaftaran berhasil, tetapi email konfirmasi gagal dikirim. Silakan periksa konfigurasi email atau hubungi admin.';
            }

            return $redirect->with($flash);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}
