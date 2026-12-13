<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        View::composer('*', function ($view): void {
            try {
                $categories = Schema::hasTable('categories')
                    ? Category::withCount('products')->get()
                    : collect();
                $cartCount = (Auth::check() && Schema::hasTable('carts'))
                    ? (int) Cart::where('user_id', Auth::id())->sum('quantity')
                    : 0;
            } catch (Throwable) {
                $categories = collect();
                $cartCount = 0;
            }

            $view->with('categories', $categories)
                ->with('cartCount', $cartCount);
        });
    }
}
