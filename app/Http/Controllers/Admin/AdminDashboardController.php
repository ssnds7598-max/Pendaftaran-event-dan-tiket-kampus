<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalEvents = Event::count();
        $publishedEvents = Event::where('status', 'published')->count();
        $totalStudents = User::where('role', 'student')->count();
        $totalTicketsSold = Ticket::count();
        $totalCheckIns = CheckIn::count();
        $totalRevenue = Order::where('status', 'paid')->sum('total_amount');

        $recentEvents = Event::with('category')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentOrders = Order::with(['user', 'event', 'payment'])
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $recentCheckIns = CheckIn::with(['ticket.user', 'event', 'scannedByUser'])
            ->orderBy('check_in_time', 'desc')
            ->take(6)
            ->get();

        // Monthly stats for chart (Cross-DB compatible for MySQL, MariaDB & SQLite testing)
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $monthExpr = $isSqlite ? "strftime('%Y-%m', created_at)" : "DATE_FORMAT(created_at, '%Y-%m')";

        $monthlyRegistrations = Order::where('status', 'paid')
            ->select(DB::raw("{$monthExpr} as month"), DB::raw('count(*) as count'), DB::raw('sum(total_amount) as revenue'))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalEvents',
            'publishedEvents',
            'totalStudents',
            'totalTicketsSold',
            'totalCheckIns',
            'totalRevenue',
            'recentEvents',
            'recentOrders',
            'recentCheckIns',
            'monthlyRegistrations'
        ));
    }
}
