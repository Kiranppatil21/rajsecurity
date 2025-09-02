<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache; // Add this import

class PageController extends Controller
{

        public function home()
        {
            $page = Page::where('slug', 'home')->active()->first();

            if (!$page) {
                // Provide a default object for the view
                $page = (object)[
                    'title' => 'Home',
                    'content' => '<p>Welcome to Raj Security Services.</p>',
                    'meta_description' => 'Professional security services home page.',
                    'meta_keywords' => 'security, services, home'
                ];
            }

            return view('frontend.home', compact('page'));
        }

    // public function home()
    // {
    //     // You can create a specific home page or use a page with slug 'home'
    //     $page = Page::where('slug', 'home')->active()->first();
        
    //     if (!$page) {
    //         // Fallback to a default home view
    //         return view('frontend.home');
    //     }
        
    //     return view('frontend.page', compact('page'));
    // }

    public function show($slug)
    {
        // Option 1: With caching (if you want to use caching)
        $page = Cache::remember("page.{$slug}", 3600, function () use ($slug) {
            return Page::where('slug', $slug)->active()->firstOrFail();
        });
        
        // Option 2: Without caching (simpler approach)
        // $page = Page::where('slug', $slug)->active()->firstOrFail();
        
        return view('frontend.page', compact('page'));
    }
}
