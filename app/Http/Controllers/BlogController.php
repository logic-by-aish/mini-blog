<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display the public blog list page.
     */
    public function index(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('blog.index', compact('categories'));
    }

    /**
     * Display the blog detail page.
     */
    public function show(Blog $blog): View
    {
        // Only show published blogs
        if ($blog->status !== 'published') {
            abort(404);
        }

        $blog->load(['category', 'tags']);

        // Get related blogs from same category
        $relatedBlogs = Blog::where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->published()
            ->latest()
            ->take(3)
            ->get();

        return view('blog.show', compact('blog', 'relatedBlogs'));
    }
}
