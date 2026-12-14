<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'event', 'payment', 'items.ticketType']);

        if ($request->filled('search')) {
            $keyword = '%' . $request->search . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('order_number', 'like', $keyword)
                    ->orWhereHas('user', function ($uq) use ($keyword) {
                        $uq->where('name', 'like', $keyword)
                            ->orWhere('nim', 'like', $keyword)
                            ->orWhere('email', 'like', $keyword);
                    })
                    ->orWhereHas('event', function ($eq) use ($keyword) {
                        $eq->where('title', 'like', $keyword);
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $stats = [
            'total_transactions' => Order::count(),
            'paid_transactions' => Order::where('status', 'paid')->count(),
            'pending_transactions' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('status', 'paid')->sum('total_amount'),
        ];

        return view('admin.transactions.index', compact('orders', 'stats'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'event', 'items.ticketType', 'payment', 'tickets.checkIn']);
        return view('admin.transactions.show', compact('order'));
    }
}
