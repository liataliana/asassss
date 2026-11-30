<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $stats = [
            'books' => Book::count(),
            'categories' => Category::count(),
            'readers' => User::where('role', 'user')->count(),
        ];

        return view('pages.about', compact('stats'));
    }
}
