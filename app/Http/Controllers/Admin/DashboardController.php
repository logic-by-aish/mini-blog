<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalBlogs = Blog::count();
        $publishedBlogs = Blog::published()->count();
        $totalCategories = Category::count();
        $recentBlogs = Blog::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBlogs',
            'publishedBlogs',
            'totalCategories',
            'recentBlogs'
        ));
    }
}
