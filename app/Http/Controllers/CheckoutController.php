<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cart = Cart::where('user_id', $request->user()->id)->first();

        if (! $cart) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $items = $cart->items()->with('book.category')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        foreach ($items as $item) {
            if (! $item->book || $item->book->stock < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok buku "' . ($item->book->title ?? 'tidak diketahui') . '" tidak mencukupi. Silakan sesuaikan jumlah di keranjang.');
            }
        }

        $totalPrice = $items->sum(fn ($item) => (float) $item->book->price * $item->quantity);
        $totalQuantity = $items->sum('quantity');

        return view('checkout.index', compact('items', 'totalPrice', 'totalQuantity'));
    }

    public function buyNow(Request $request, Book $book): View|RedirectResponse
    {
        if ($book->stock <= 0) {
            return redirect()->route('books.index')
                ->with('error', 'Maaf, stok buku "' . $book->title . '" sedang habis.');
        }

        $items = collect([
            (object) [
                'book' => $book->load('category'),
                'quantity' => 1,
            ],
        ]);

        $totalPrice = (float) $book->price;
        $totalQuantity = 1;
        $buyNow = true;
        $buyNowBook = $book;

        return view('checkout.index', compact(
            'items',
            'totalPrice',
            'totalQuantity',
            'buyNow',
            'buyNowBook'
        ));
    }

    public function storeBuyNow(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'shipping_address' => ['required', 'string', 'min:10', 'max:1000'],
            'payment_method' => ['required', 'in:BCA,BRI,BNI,Mandiri'],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.min' => 'Alamat pengiriman minimal 10 karakter.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        try {
            $order = DB::transaction(function () use ($request, $book, $validated) {
                $lockedBook = Book::whereKey($book->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedBook || $lockedBook->stock < 1) {
                    throw ValidationException::withMessages([
                        'stock' => 'Maaf, stok buku "' . $book->title . '" sudah habis.',
                    ]);
                }

                $unitPrice = (float) $lockedBook->price;

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'order_code' => $this->generateUniqueOrderCode(),
                    'recipient_name' => $validated['recipient_name'],
                    'phone' => $validated['phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'total_price' => $unitPrice,
                    'payment_method' => 'Transfer Bank - ' . $validated['payment_method'],
                    'payment_status' => 'Paid',
                    'order_status' => 'Pending',
                ]);

                $order->items()->create([
                    'book_id' => $lockedBook->id,
                    'book_title' => $lockedBook->title,
                    'price' => $unitPrice,
                    'quantity' => 1,
                    'subtotal' => $unitPrice,
                ]);

                $lockedBook->decrement('stock', 1);

                return $order;
            });
        } catch (ValidationException $e) {
            return back()
                ->withInput()
                ->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('orders.success', $order)
            ->with('success', 'Checkout berhasil! Pembayaran tercatat dan pesanan menunggu persetujuan admin.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'shipping_address' => ['required', 'string', 'min:10', 'max:1000'],
            'payment_method' => ['required', 'in:BCA,BRI,BNI,Mandiri'],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.min' => 'Alamat pengiriman minimal 10 karakter.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $user = $request->user();

        try {
            $order = DB::transaction(function () use ($user, $validated) {
                $cart = Cart::where('user_id', $user->id)->first();

                if (! $cart) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang belanja Anda kosong.',
                    ]);
                }

                $cartItems = $cart->items()->get();

                if ($cartItems->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang belanja Anda kosong.',
                    ]);
                }

                $bookIds = $cartItems->pluck('book_id')->sort()->values();

                $books = Book::whereIn('id', $bookIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $totalPrice = 0;
                $orderItemsPayload = [];

                foreach ($cartItems as $cartItem) {
                    $book = $books->get($cartItem->book_id);

                    if (! $book || $cartItem->quantity < 1 || $book->stock < $cartItem->quantity) {
                        $title = $book?->title ?? 'Buku';
                        $available = $book?->stock ?? 0;

                        throw ValidationException::withMessages([
                            'stock' => 'Stok buku "' . $title . '" tidak mencukupi (tersisa ' . $available . ').',
                        ]);
                    }

                    $unitPrice = (float) $book->price;
                    $subtotal = $unitPrice * $cartItem->quantity;
                    $totalPrice += $subtotal;

                    $orderItemsPayload[] = [
                        'book' => $book,
                        'book_title' => $book->title,
                        'price' => $unitPrice,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = Order::create([
                    'user_id' => $user->id,
                    'order_code' => $this->generateUniqueOrderCode(),
                    'recipient_name' => $validated['recipient_name'],
                    'phone' => $validated['phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'total_price' => $totalPrice,
                    'payment_method' => 'Transfer Bank - ' . $validated['payment_method'],
                    'payment_status' => 'Paid',
                    'order_status' => 'Pending',
                ]);

                foreach ($orderItemsPayload as $payload) {
                    $order->items()->create([
                        'book_id' => $payload['book']->id,
                        'book_title' => $payload['book_title'],
                        'price' => $payload['price'],
                        'quantity' => $payload['quantity'],
                        'subtotal' => $payload['subtotal'],
                    ]);

                    $payload['book']->decrement('stock', $payload['quantity']);
                }

                $cart->items()->delete();

                return $order;
            });
        } catch (ValidationException $e) {
            return redirect()->route('cart.index')
                ->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('orders.success', $order)
            ->with('success', 'Checkout berhasil! Pembayaran tercatat dan pesanan menunggu persetujuan admin.');
    }

    private function generateUniqueOrderCode(): string
    {
        do {
            $code = 'BKV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}
