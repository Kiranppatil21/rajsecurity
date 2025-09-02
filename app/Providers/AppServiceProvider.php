<?php

namespace App\Providers;
use App\Models\Page;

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
        view()->composer('layouts.frontend', function ($view) {
        $view->with('menuPages', Page::where('is_active', true)->orderBy('sort_order')->get());
        }); 
    }
}
