<div>
    <form wire:submit="save">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Blog Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('title') is-invalid @enderror"
                                   id="title"
                                   wire:model.live="title"
                                   placeholder="Enter blog title">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text"
                                       class="form-control @error('slug') is-invalid @enderror"
                                       id="slug"
                                       wire:model="slug"
                                       placeholder="url-friendly-slug">
                                <button type="button" class="btn btn-outline-secondary" wire:click="generateSlug">
                                    <i class="bi bi-arrow-repeat"></i> Generate
                                </button>
                            </div>
                            @error('slug')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="short_description" class="form-label">Short Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('short_description') is-invalid @enderror"
                                      id="short_description"
                                      wire:model="short_description"
                                      rows="2"
                                      maxlength="500"
                                      placeholder="Brief description for the blog card"></textarea>
                            @error('short_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">{{ strlen($short_description) }}/500 characters</div>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('content') is-invalid @enderror"
                                      id="content"
                                      wire:model="content"
                                      rows="10"
                                      placeholder="Write your blog content here..."></textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Publish</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                    id="status"
                                    wire:model="status">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="save">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ $blog && $blog->exists ? 'Update Blog' : 'Create Blog' }}
                                </span>
                                <span wire:loading wire:target="save">
                                    <span class="spinner-border spinner-border-sm me-1"></span>
                                    Saving...
                                </span>
                            </button>
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Category <span class="text-danger">*</span></h5>
                    </div>
                    <div class="card-body">
                        <select class="form-select @error('category_id') is-invalid @enderror"
                                wire:model="category_id">
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Tags</h5>
                    </div>
                    <div class="card-body">
                        @if($tags->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($tags as $tag)
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="tag_{{ $tag->id }}"
                                               value="{{ $tag->id }}"
                                               wire:model="selectedTags">
                                        <label class="form-check-label" for="tag_{{ $tag->id }}">
                                            {{ $tag->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted mb-0 small">No tags available.</p>
                        @endif
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Featured Image</h5>
                    </div>
                    <div class="card-body">
                        @if($existingImage)
                            <div class="mb-3">
                                <img src="{{ Storage::url($existingImage) }}"
                                     alt="Current image"
                                     class="img-fluid rounded mb-2 image-preview">
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger d-block w-100"
                                        wire:click="removeImage">
                                    <i class="bi bi-trash me-1"></i> Remove Image
                                </button>
                            </div>
                        @endif

                        @if($image)
                            <div class="mb-3">
                                <img src="{{ $image->temporaryUrl() }}"
                                     alt="Preview"
                                     class="img-fluid rounded mb-2 image-preview">
                            </div>
                        @endif

                        <input type="file"
                               class="form-control @error('image') is-invalid @enderror"
                               wire:model="image"
                               accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Max size: 2MB. Formats: JPG, PNG, GIF, WebP</div>

                        <div wire:loading wire:target="image" class="mt-2">
                            <span class="spinner-border spinner-border-sm"></span>
                            Uploading...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
