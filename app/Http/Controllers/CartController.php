<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $this->getOrCreateCart($request);
        $items = $cart->items()->with('book.category')->get();

        $totalPrice = $items->sum(function (CartItem $item) {
            return (float) $item->book->price * $item->quantity;
        });

        $totalQuantity = $items->sum('quantity');

        return view('cart.index', compact('cart', 'items', 'totalPrice', 'totalQuantity'));
    }

    public function add(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ], [
            'quantity.integer' => 'Jumlah buku harus berupa angka bulat.',
            'quantity.min' => 'Jumlah buku minimal 1.',
        ]);

        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku "' . $book->title . '" sedang habis.');
        }

        $quantityToAdd = (int) ($validated['quantity'] ?? 1);
        $cart = $this->getOrCreateCart($request);

        $existingItem = $cart->items()->where('book_id', $book->id)->first();
        $newQuantity = ($existingItem?->quantity ?? 0) + $quantityToAdd;

        if ($newQuantity > $book->stock) {
            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia (' . $book->stock . ' buku). Saat ini di keranjang Anda ada ' . ($existingItem?->quantity ?? 0) . ' buku.'
            );
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'book_id' => $book->id,
                'quantity' => $newQuantity,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Buku "' . $book->title . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa angka.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        $book = $cartItem->book;
        if (! $book || $book->stock <= 0) {
            $cartItem->delete();
            return back()->with('error', 'Buku sudah tidak tersedia dan dihapus dari keranjang.');
        }

        $quantity = (int) $validated['quantity'];
        if ($quantity > $book->stock) {
            return back()->with('error', 'Stok "' . $book->title . '" hanya tersisa ' . $book->stock . ' eksemplar.');
        }

        $cartItem->update(['quantity' => $quantity]);

        return back()->with('success', 'Jumlah buku "' . $book->title . '" berhasil diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 403);

        $title = $cartItem->book?->title ?? 'Buku';
        $cartItem->delete();

        return back()->with('success', '"' . $title . '" dihapus dari keranjang.');
    }

    private function getOrCreateCart(Request $request): Cart
    {
        return Cart::firstOrCreate(['user_id' => $request->user()->id]);
    }
}
