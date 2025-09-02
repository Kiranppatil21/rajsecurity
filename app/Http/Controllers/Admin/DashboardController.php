<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPages = Page::count();
        $activePages = Page::active()->count();
        $recentPages = Page::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalPages', 'activePages', 'recentPages'));
    }
}
