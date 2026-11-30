<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\ContactMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('components.pagination');

        View::composer('layouts.app', function ($view): void {
            $cartCount = 0;

            if (Auth::check()) {
                $cart = Cart::where('user_id', Auth::id())->first();
                $cartCount = $cart ? (int) $cart->items()->sum('quantity') : 0;
            }

            $view->with('navCartCount', $cartCount);
        });

        View::composer('layouts.admin', function ($view): void {
            $unreadMessagesCount = ContactMessage::where('status', 'unread')->count();
            $view->with('adminUnreadMessages', $unreadMessagesCount);
        });
    }
}
