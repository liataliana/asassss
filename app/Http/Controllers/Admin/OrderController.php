<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $orderStatus = $request->input('order_status');
        $paymentStatus = $request->input('payment_status');

        $orders = Order::with('user')
            ->withCount('items')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('order_code', 'like', '%' . $search . '%')
                        ->orWhere('recipient_name', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($orderStatus !== null && $orderStatus !== '', function ($query) use ($orderStatus) {
                $query->where('order_status', $orderStatus);
            })
            ->when($paymentStatus !== null && $paymentStatus !== '', function ($query) use ($paymentStatus) {
                $query->where('payment_status', $paymentStatus);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'search', 'orderStatus', 'paymentStatus'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.book']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => ['required', 'in:Pending,Processing,Shipped,Completed,Cancelled'],
            'payment_status' => ['required', 'in:Pending,Paid'],
        ], [
            'order_status.required' => 'Status pesanan wajib dipilih.',
            'order_status.in' => 'Status pesanan tidak valid.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in' => 'Status pembayaran tidak valid.',
        ]);

        try {
            DB::transaction(function () use ($order, $validated) {
                $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);
                $previousStatus = $lockedOrder->order_status;
                $newStatus = $validated['order_status'];

                // Restore stock when cancelling an active order; re-reserve if un-cancelling.
                if ($previousStatus !== 'Cancelled' && $newStatus === 'Cancelled') {
                    foreach ($lockedOrder->items as $item) {
                        if ($item->book_id) {
                            Book::where('id', $item->book_id)->increment('stock', $item->quantity);
                        }
                    }
                } elseif ($previousStatus === 'Cancelled' && $newStatus !== 'Cancelled') {
                    foreach ($lockedOrder->items as $item) {
                        if ($item->book_id) {
                            $book = Book::lockForUpdate()->find($item->book_id);
                            if (! $book || $book->stock < $item->quantity) {
                                throw ValidationException::withMessages([
                                    'order_status' => 'Stok buku "' . $item->book_title . '" tidak mencukupi untuk mengaktifkan kembali pesanan ini.',
                                ]);
                            }
                            $book->decrement('stock', $item->quantity);
                        }
                    }
                }

                $lockedOrder->update([
                    'order_status' => $newStatus,
                    'payment_status' => $validated['payment_status'],
                ]);
            });
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan dan pembayaran untuk ' . $order->order_code . ' berhasil diperbarui.');
    }
}
