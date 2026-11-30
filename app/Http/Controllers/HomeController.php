<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('books')
            ->orderBy('name')
            ->get();

        $latestBooks = Book::with('category')
            ->latest()
            ->take(4)
            ->get();

        $popularBooks = Book::with('category')
            ->withSum('orderItems as total_sold', 'quantity')
            ->orderByDesc('total_sold')
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        $recommendedBooks = Book::with('category')
            ->where('stock', '>', 0)
            ->orderByDesc('publication_year')
            ->orderBy('title')
            ->take(4)
            ->get();

        $stats = [
            'books' => Book::count(),
            'categories' => $categories->count(),
            'stock' => (int) Book::sum('stock'),
        ];

        return view('home', compact(
            'categories',
            'latestBooks',
            'popularBooks',
            'recommendedBooks',
            'stats'
        ));
    }
}
