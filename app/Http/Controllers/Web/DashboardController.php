<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Media;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPages = Page::count();
        $publishedPages = Page::where('is_published', true)->count();
        $totalMedia = Media::count();
        $recentPages = Page::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('totalPages', 'publishedPages', 'totalMedia', 'recentPages'));
    }
}