<x-public-layout>
    <!-- Blog Header -->
    <div class="bg-light py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}?category={{ $blog->category_id }}">{{ $blog->category->name }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($blog->title, 30) }}</li>
                </ol>
            </nav>
            <div class="row">
                <div class="col-lg-8">
                    <span class="badge bg-primary mb-3">{{ $blog->category->name }}</span>
                    <h1 class="display-5 fw-bold mb-3">{{ $blog->title }}</h1>
                    <p class="lead text-muted">{{ $blog->short_description }}</p>
                    <div class="d-flex align-items-center text-muted">
                        <i class="bi bi-calendar me-2"></i>
                        <span>{{ $blog->created_at->format('F d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog Content -->
    <div class="container py-5">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Featured Image -->
                @if($blog->image)
                    <div class="mb-4">
                        <img src="{{ Storage::url($blog->image) }}"
                             alt="{{ $blog->title }}"
                             class="img-fluid rounded shadow-sm w-100"
                             style="max-height: 500px; object-fit: cover;">
                    </div>
                @endif

                <!-- Blog Body -->
                <article class="blog-content">
                    {!! nl2br(e($blog->content)) !!}
                </article>

                <!-- Tags -->
                @if($blog->tags->count() > 0)
                    <div class="mt-5 pt-4 border-top">
                        <h6 class="text-muted mb-3">
                            <i class="bi bi-tags me-2"></i>Tags
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($blog->tags as $tag)
                                <span class="badge bg-light text-dark border">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Share Buttons -->
                <div class="mt-4 pt-4 border-top">
                    <h6 class="text-muted mb-3">
                        <i class="bi bi-share me-2"></i>Share this article
                    </h6>
                    <div class="d-flex gap-2">
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($blog->title) }}"
                           target="_blank"
                           class="btn btn-outline-dark btn-sm">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                           target="_blank"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($blog->title) }}"
                           target="_blank"
                           class="btn btn-outline-info btn-sm">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <button class="btn btn-outline-secondary btn-sm"
                                onclick="navigator.clipboard.writeText('{{ request()->url() }}'); alert('Link copied!');">
                            <i class="bi bi-link-45deg"></i>
                        </button>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-5">
                    <a href="{{ route('blog.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-arrow-left me-2"></i>Back to all blogs
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Related Posts -->
                @if($relatedBlogs->count() > 0)
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">
                                <i class="bi bi-collection me-2"></i>Related Posts
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @foreach($relatedBlogs as $related)
                                    <a href="{{ route('blog.show', $related->slug) }}"
                                       class="list-group-item list-group-item-action">
                                        <div class="d-flex">
                                            @if($related->image)
                                                <img src="{{ Storage::url($related->image) }}"
                                                     alt="{{ $related->title }}"
                                                     class="rounded me-3"
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center"
                                                     style="width: 60px; height: 60px;">
                                                    <i class="bi bi-image text-white"></i>
                                                </div>
                                            @endif
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">{{ Str::limit($related->title, 40) }}</h6>
                                                <small class="text-muted">
                                                    {{ $related->created_at->format('M d, Y') }}
                                                </small>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Category Info -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body text-center">
                        <i class="bi bi-folder display-4 text-primary"></i>
                        <h6 class="mt-3">{{ $blog->category->name }}</h6>
                        <a href="{{ route('blog.index') }}?category={{ $blog->category_id }}"
                           class="btn btn-sm btn-outline-primary mt-2">
                            View all in this category
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .blog-content {
            font-size: 1.1rem;
            line-height: 1.8;
        }
        .blog-content p {
            margin-bottom: 1.5rem;
        }
    </style>
    @endpush
</x-public-layout>
