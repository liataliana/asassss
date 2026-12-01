<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            403,
            'Anda tidak berhak mengakses pesanan ini.'
        );

        $order->load('items.book');

        return view('orders.show', compact('order'));
    }

    public function success(Request $request, Order $order): View
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            403,
            'Anda tidak berhak mengakses pesanan ini.'
        );

        $order->load('items');

        return view('orders.success', compact('order'));
    }


}
