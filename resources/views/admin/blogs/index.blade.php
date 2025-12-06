<x-admin-layout>
    <x-slot name="header">
        Blogs
    </x-slot>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Blogs</h5>
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Blog
            </a>
        </div>
        <div class="card-body">
            @if($blogs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($blogs as $blog)
                                <tr>
                                    <td>{{ $loop->iteration + ($blogs->currentPage() - 1) * $blogs->perPage() }}</td>
                                    <td>
                                        @if($blog->image)
                                            <img src="{{ Storage::url($blog->image) }}"
                                                 alt="{{ $blog->title }}"
                                                 class="rounded"
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                 style="width: 50px; height: 50px;">
                                                <i class="bi bi-image text-white"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ Str::limit($blog->title, 40) }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($blog->short_description, 50) }}</small>
                                    </td>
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
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.blogs.edit', $blog) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.blogs.destroy', $blog) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this blog?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $blogs->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                    <p class="text-muted mt-2">No blogs yet.</p>
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                        Create your first blog
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
