<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_books' => Book::count(),
            'total_stock' => (int) Book::sum('stock'),
            'total_categories' => Category::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('order_status', 'Pending')->count(),
            'paid_revenue' => (float) Order::where('payment_status', 'Paid')
                ->where('order_status', '!=', 'Cancelled')
                ->sum('total_price'),
            'potential_revenue' => (float) Order::where('order_status', '!=', 'Cancelled')
                ->sum('total_price'),
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
        ];

        $recentOrders = Order::with('user')
            ->withCount('items')
            ->latest()
            ->take(6)
            ->get();

        $lowStockBooks = Book::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockBooks'));
    }
}
