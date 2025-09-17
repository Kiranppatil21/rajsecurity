<?php

namespace App\Providers;
use App\Models\Page;
use App\Models\FooterSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        view()->composer('partials.header', function($view) {
        $headerPages = Page::where('is_active', true)
            ->where('show_in_header', true)
            ->orderBy('sort_order', 'asc')
            ->get();
        $view->with('headerPages', $headerPages);
         });

        view()->composer('layouts.frontend', function ($view) {
            $view->with('headerPages',Page::where('is_active', true)
            ->where('show_in_header', true)->orderBy('sort_order')->get());
        }); 

        view()->composer('partials.footer', function($view) {
        $footerLinks = Page::where('is_active', true)
            ->where('show_in_footer_links', true)
            ->orderBy('footer_order')
            ->get();
        $footerServices = Page::where('is_active', true)
            ->where('show_in_footer_services', true)
            ->orderBy('footer_order')
            ->get();
        $footerSettings = FooterSetting::first();
        $view->with(compact('footerLinks','footerServices','footerSettings'));
        Paginator::useBootstrap();
    });
    }
}
