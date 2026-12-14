<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::withCount(['tickets', 'checkIns'])
            ->withSum(['orders' => function ($q) {
                $q->where('status', 'paid');
            }], 'total_amount')
            ->orderBy('created_at', 'desc')
            ->get();

        $facultyDistribution = User::where('role', 'student')
            ->whereNotNull('faculty')
            ->select('faculty', DB::raw('count(*) as count'))
            ->groupBy('faculty')
            ->get();

        $overallStats = [
            'total_events' => Event::count(),
            'total_tickets' => Ticket::count(),
            'total_attendees' => CheckIn::count(),
            'attendance_rate' => Ticket::count() > 0 ? round((CheckIn::count() / Ticket::count()) * 100, 1) : 0,
            'total_revenue' => Order::where('status', 'paid')->sum('total_amount'),
        ];

        return view('admin.reports.index', compact('events', 'facultyDistribution', 'overallStats'));
    }
}
