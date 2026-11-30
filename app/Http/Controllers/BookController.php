<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category');
        $sort = $request->input('sort', 'latest');

        $query = Book::with('category');

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('title', 'like', '%' . $search . '%')
                    ->orWhere('author', 'like', '%' . $search . '%')
                    ->orWhereHas('category', function ($catQuery) use ($search) {
                        $catQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($categoryId !== null && $categoryId !== '') {
            $query->where('category_id', (int) $categoryId);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular' => $query->withSum('orderItems as total_sold', 'quantity')
                ->orderByDesc('total_sold')
                ->orderByDesc('created_at'),
            default => $query->latest(),
        };

        $books = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('books')->orderBy('name')->get();
        $selectedCategory = $categoryId ? $categories->firstWhere('id', (int) $categoryId) : null;

        return view('books.index', compact(
            'books',
            'categories',
            'selectedCategory',
            'search',
            'sort'
        ));
    }

    public function show(Book $book): View
    {
        $book->load('category');

        $relatedBooks = Book::with('category')
            ->where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->latest()
            ->take(4)
            ->get();

        return view('books.show', compact('book', 'relatedBooks'));
    }
}
