<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Product;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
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
         // Comparte con el menú la cantidad de productos activos con stock bajo
        View::composer('layouts.navigation', function ($view) {
            $view->with(
                'lowStockCount',
                Auth::check() ? Product::lowStock()->where('active', true)->count() : 0
            );
        });
    }
}
