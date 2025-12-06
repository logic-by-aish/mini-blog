<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BlogApiController extends Controller
{
    /**
     * Display a listing of published blogs.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Blog::with(['category', 'tags'])
            ->published()
            ->latest();

        // Search by title
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%");
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Paginate results (6 per page as per requirements)
        $blogs = $query->paginate(6);

        return BlogResource::collection($blogs);
    }
}
