<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        return view('admin.orders.index', compact(
            'orders',
            'search',
            'orderStatus',
            'paymentStatus'
        ));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.book']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Admin menyetujui pesanan.
     */
    public function approve(Order $order): RedirectResponse
    {
        $updated = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->order_status !== 'Pending') {
                return false;
            }

            $lockedOrder->update([
                'order_status' => 'Completed',
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with(
                'error',
                'Pesanan ini tidak dapat disetujui karena statusnya sudah berubah.'
            );
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pesanan berhasil disetujui dan statusnya sekarang Selesai.');
    }

    /**
     * Admin menolak pesanan dan mengembalikan stok buku.
     */
    public function reject(Order $order): RedirectResponse
    {
        $updated = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->order_status !== 'Pending') {
                return false;
            }

            $lockedOrder->load('items');

            foreach ($lockedOrder->items as $item) {
                if (! $item->book_id) {
                    continue;
                }

                $book = Book::whereKey($item->book_id)
                    ->lockForUpdate()
                    ->first();

                if ($book) {
                    $book->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->update([
                'order_status' => 'Rejected',
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with(
                'error',
                'Pesanan ini tidak dapat ditolak karena statusnya sudah berubah.'
            );
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pesanan berhasil ditolak dan stok buku telah dikembalikan.');
    }
}
