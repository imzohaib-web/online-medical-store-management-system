<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        
        View::composer('layouts.admin_dashboard_aside_master', function ($view) {
            $pendingCount = Order::where('status', 'pending')->count();
            $view->with('pendingCount', $pendingCount);
        });

        View::composer('layouts.buyer_navbar_master', function ($view) {
            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
            $view->with('cartCount', $cartCount);
        });
    }

    public function register()
    {
        //
    }
}