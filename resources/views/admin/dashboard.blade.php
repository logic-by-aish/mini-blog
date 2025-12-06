<x-admin-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Total Blogs</h6>
                            <h2 class="mb-0">{{ $totalBlogs }}</h2>
                        </div>
                        <i class="bi bi-file-earmark-text fs-1 opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('admin.blogs.index') }}" class="text-white text-decoration-none small">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Published</h6>
                            <h2 class="mb-0">{{ $publishedBlogs }}</h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <span class="text-white small">Active posts</span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Categories</h6>
                            <h2 class="mb-0">{{ $totalCategories }}</h2>
                        </div>
                        <i class="bi bi-folder fs-1 opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('admin.categories.index') }}" class="text-dark text-decoration-none small">
                        Manage <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Blogs</h5>
                </div>
                <div class="card-body">
                    @if($recentBlogs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBlogs as $blog)
                                        <tr>
                                            <td>{{ Str::limit($blog->title, 30) }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $blog->category->name }}</span>
                                            </td>
                                            <td>
                                                @if($blog->status === 'published')
                                                    <span class="badge bg-success">Published</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Draft</span>
                                                @endif
                                            </td>
                                            <td>{{ $blog->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No blogs yet. <a href="{{ route('admin.blogs.create') }}">Create one</a></p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>New Blog Post
                        </a>
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-primary">
                            <i class="bi bi-folder-plus me-2"></i>New Category
                        </a>
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary" target="_blank">
                            <i class="bi bi-eye me-2"></i>View Public Site
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
