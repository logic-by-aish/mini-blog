<x-public-layout>
    <!-- Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 fw-bold">Welcome to Mini Blog</h1>
                    <p class="lead">Discover amazing articles on technology, lifestyle, travel, and more.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <i class="bi bi-journal-richtext display-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="bg-light py-4">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               id="searchInput"
                               class="form-control"
                               placeholder="Search blogs by title...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select id="categoryFilter" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button id="resetFilters" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog Grid -->
    <div class="container py-5">
        <div class="row g-4" id="blogGrid">
            <!-- Blog cards will be loaded here via JavaScript -->
        </div>

        <!-- Loading Spinner -->
        <div id="loadingSpinner" class="text-center py-5 d-none">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <!-- No Results Message -->
        <div id="noResults" class="text-center py-5 d-none">
            <i class="bi bi-search display-1 text-muted"></i>
            <h4 class="mt-3">No blogs found</h4>
            <p class="text-muted">Try adjusting your search or filter criteria.</p>
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-4">
            <button id="loadMoreBtn" class="btn btn-primary btn-lg px-5 d-none">
                <i class="bi bi-arrow-down-circle me-2"></i>Load More
            </button>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const blogGrid = document.getElementById('blogGrid');
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const resetFilters = document.getElementById('resetFilters');
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const noResults = document.getElementById('noResults');

            let currentPage = 1;
            let isLoading = false;
            let hasMore = true;

            // Debounce function
            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Render blog card HTML
            function renderBlogCard(blog) {
                const imageHtml = blog.image_url
                    ? `<img src="${blog.image_url}" class="card-img-top" alt="${blog.title}" style="height: 200px; object-fit: cover;">`
                    : `<div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                         <i class="bi bi-image text-white display-4"></i>
                       </div>`;

                const tagsHtml = blog.tags && blog.tags.length > 0
                    ? blog.tags.map(tag => `<span class="badge bg-light text-dark tag-badge">${tag.name}</span>`).join('')
                    : '';

                return `
                    <div class="col-md-6 col-lg-4">
                        <div class="card blog-card h-100 shadow-sm">
                            <a href="/blog/${blog.slug}" class="text-decoration-none">
                                ${imageHtml}
                            </a>
                            <div class="card-body">
                                <div class="mb-2">
                                    <span class="badge bg-primary category-badge">${blog.category.name}</span>
                                </div>
                                <a href="/blog/${blog.slug}" class="text-decoration-none text-dark">
                                    <h5 class="card-title">${blog.title}</h5>
                                </a>
                                <p class="card-text text-muted">${blog.short_description}</p>
                                ${tagsHtml ? `<div class="mb-2">${tagsHtml}</div>` : ''}
                            </div>
                            <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>
                                    ${new Date(blog.created_at).toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric'
                                    })}
                                </small>
                                <a href="/blog/${blog.slug}" class="btn btn-sm btn-outline-primary">
                                    Read More <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            }

            // Fetch blogs from API
            async function fetchBlogs(page = 1, append = false) {
                if (isLoading) return;

                isLoading = true;
                loadingSpinner.classList.remove('d-none');
                loadMoreBtn.classList.add('d-none');
                noResults.classList.add('d-none');

                const search = searchInput.value.trim();
                const category = categoryFilter.value;

                const params = new URLSearchParams();
                params.append('page', page);
                if (search) params.append('search', search);
                if (category) params.append('category', category);

                try {
                    const response = await fetch(`/api/blogs?${params.toString()}`);
                    const data = await response.json();

                    loadingSpinner.classList.add('d-none');
                    isLoading = false;

                    if (!append) {
                        blogGrid.innerHTML = '';
                    }

                    if (data.data.length === 0 && !append) {
                        noResults.classList.remove('d-none');
                        return;
                    }

                    data.data.forEach(blog => {
                        blogGrid.insertAdjacentHTML('beforeend', renderBlogCard(blog));
                    });

                    // Pagination info is in meta object for Laravel API Resources
                    const meta = data.meta || data;
                    hasMore = meta.current_page < meta.last_page;

                    if (hasMore) {
                        loadMoreBtn.classList.remove('d-none');
                    } else {
                        loadMoreBtn.classList.add('d-none');
                    }

                } catch (error) {
                    console.error('Error fetching blogs:', error);
                    loadingSpinner.classList.add('d-none');
                    isLoading = false;
                }
            }

            // Load more blogs
            function loadMore() {
                if (!hasMore || isLoading) return;
                currentPage++;
                fetchBlogs(currentPage, true);
            }

            // Event listeners
            searchInput.addEventListener('input', debounce(() => {
                currentPage = 1;
                hasMore = true;
                fetchBlogs(1, false);
            }, 300));

            categoryFilter.addEventListener('change', () => {
                currentPage = 1;
                hasMore = true;
                fetchBlogs(1, false);
            });

            resetFilters.addEventListener('click', () => {
                searchInput.value = '';
                categoryFilter.value = '';
                currentPage = 1;
                hasMore = true;
                fetchBlogs(1, false);
            });

            loadMoreBtn.addEventListener('click', loadMore);

            // Initial load
            fetchBlogs(1, false);
        });
    </script>
    @endpush
</x-public-layout>
