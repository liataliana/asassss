<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $users = User::where('role', 'user')
            ->withCount(['orders', 'contactMessages'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function show(User $user): View
    {
        abort_unless($user->role === 'user', 404);

        $orders = $user->orders()
            ->withCount('items')
            ->latest()
            ->get();

        $messages = $user->contactMessages()
            ->latest()
            ->get();

        return view('admin.users.show', compact('user', 'orders', 'messages'));
    }
}
