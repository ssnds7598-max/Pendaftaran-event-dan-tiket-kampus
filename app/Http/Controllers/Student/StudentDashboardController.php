<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    /**
     * Student Dashboard Overview
     */
    public function index(): View
    {
        $user = auth()->user();

        $totalRegisteredEvents = Order::where('user_id', $user->id)
            ->where('status', 'paid')
            ->distinct('event_id')
            ->count('event_id');

        $activeTicketsCount = Ticket::where('user_id', $user->id)
            ->where('status', 'valid')
            ->count();

        $usedTicketsCount = Ticket::where('user_id', $user->id)
            ->where('status', 'used')
            ->count();

        $recentOrders = Order::with(['event', 'items.ticketType', 'payment'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $upcomingTickets = Ticket::with(['event', 'ticketType'])
            ->where('user_id', $user->id)
            ->where('status', 'valid')
            ->whereHas('event', function ($q) {
                $q->where('start_date', '>=', now());
            })
            ->take(3)
            ->get();

        return view('student.dashboard', compact(
            'user',
            'totalRegisteredEvents',
            'activeTicketsCount',
            'usedTicketsCount',
            'recentOrders',
            'upcomingTickets'
        ));
    }

    /**
     * My Tickets
     */
    public function tickets(): View
    {
        $user = auth()->user();

        $tickets = Ticket::with(['event.category', 'ticketType', 'checkIn'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('student.tickets', compact('tickets'));
    }

    /**
     * Show Digital Ticket with QR Code
     */
    public function showTicket(string $ticketCode): View
    {
        $user = auth()->user();

        $ticket = Ticket::with(['event.category', 'ticketType', 'user', 'order.payment', 'checkIn'])
            ->where('ticket_code', $ticketCode)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('student.ticket-detail', compact('ticket'));
    }

    /**
     * Download a ticket as a PDF.
     */
    public function downloadTicketPdf(string $ticketCode)
    {
        $ticket = Ticket::with(['event.category', 'ticketType', 'user', 'order.payment', 'checkIn'])
            ->where('ticket_code', $ticketCode)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return Pdf::loadView('student.ticket-pdf', compact('ticket'))
            ->setPaper('a4')
            ->download(strtolower($ticket->ticket_code).'.pdf');
    }

    /**
     * Transaction / Registration History
     */
    public function registrations(): View
    {
        $user = auth()->user();

        $orders = Order::with(['event', 'items.ticketType', 'payment', 'tickets'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('student.registrations', compact('orders'));
    }

    /**
     * Show Order Detail
     */
    public function showOrder(int $id): View
    {
        $user = auth()->user();

        $order = Order::with(['event.category', 'items.ticketType', 'payment', 'tickets.ticketType'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('student.order-detail', compact('order'));
    }

    /**
     * My Profile View
     */
    public function profile(): View
    {
        $user = auth()->user();

        return view('student.profile', compact('user'));
    }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:25'],
            'faculty' => ['required', 'string', 'max:255'],
            'study_program' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'current_password' => ['nullable', 'required_with:new_password'],
            'new_password' => ['nullable', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->phone_number = $validated['phone_number'];
        $user->faculty = $validated['faculty'];
        $user->study_program = $validated['study_program'];

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        if ($request->filled('new_password')) {
            if (! Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok.']);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        ActivityLog::record('profile_update', "Profil mahasiswa {$user->name} diperbarui.", null, $user->id);

        return back()->with('success', 'Profil mahasiswa Anda berhasil diperbarui!');
    }
}
