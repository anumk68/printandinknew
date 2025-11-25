<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use Illuminate\Support\Facades\View;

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
   View::composer('layout.header', function ($view) {
    $user_id   = Auth::id();
    $cookie_id = request()->cookie('cart_cookie');

    $cartCount = 0;
    $cartItems = collect();

    if ($user_id) {
        // ✅ Logged in user ka cart
        $cartItems = \App\Models\Cart::with(['product', 'product_image'])
            ->where('user_id', $user_id)
            ->get();
    } elseif ($cookie_id) {
        // ✅ Guest user ka cart (cookie based)
        $cartItems = \App\Models\Cart::with(['product', 'product_image'])
            ->where('cookie_id', $cookie_id)
            ->get();
    }

    $cartCount = $cartItems->count();

    $view->with(compact('cartCount', 'cartItems'));
});

}
}
