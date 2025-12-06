<?php

namespace App\Livewire\Admin;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogForm extends Component
{
    use WithFileUploads;

    public ?Blog $blog = null;
    public $title = '';
    public $slug = '';
    public $category_id = '';
    public $short_description = '';
    public $content = '';
    public $status = 'draft';
    public $image;
    public $existingImage = '';
    public $selectedTags = [];

    protected $rules = [
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'short_description' => 'required|string|max:500',
        'content' => 'required|string',
        'status' => 'required|in:published,draft',
        'image' => 'nullable|image|max:2048',
        'selectedTags' => 'array',
    ];

    protected $messages = [
        'title.required' => 'The blog title is required.',
        'slug.required' => 'The slug is required.',
        'slug.unique' => 'This slug is already taken.',
        'category_id.required' => 'Please select a category.',
        'short_description.required' => 'Short description is required.',
        'short_description.max' => 'Short description cannot exceed 500 characters.',
        'content.required' => 'Blog content is required.',
        'image.image' => 'The file must be an image.',
        'image.max' => 'Image size cannot exceed 2MB.',
    ];

    public function mount(?Blog $blog = null)
    {
        if ($blog && $blog->exists) {
            $this->blog = $blog;
            $this->title = $blog->title;
            $this->slug = $blog->slug;
            $this->category_id = $blog->category_id;
            $this->short_description = $blog->short_description;
            $this->content = $blog->content;
            $this->status = $blog->status;
            $this->existingImage = $blog->image;
            $this->selectedTags = $blog->tags->pluck('id')->toArray();
        }
    }

    public function updatedTitle($value)
    {
        if (!$this->blog || !$this->blog->exists) {
            $this->slug = Str::slug($value);
        }
    }

    public function generateSlug()
    {
        $this->slug = Str::slug($this->title);
    }

    public function save()
    {
        // Add unique validation for slug
        $slugRule = 'unique:blogs,slug';
        if ($this->blog && $this->blog->exists) {
            $slugRule .= ',' . $this->blog->id;
        }

        $this->rules['slug'] = 'required|string|max:255|' . $slugRule;

        $validated = $this->validate();

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'category_id' => $this->category_id,
            'short_description' => $this->short_description,
            'content' => $this->content,
            'status' => $this->status,
        ];

        // Handle image upload
        if ($this->image) {
            // Delete old image if updating
            if ($this->existingImage) {
                Storage::delete($this->existingImage);
            }
            $data['image'] = $this->image->store('blogs', 'public');
        }

        if ($this->blog && $this->blog->exists) {
            $this->blog->update($data);
            $this->blog->tags()->sync($this->selectedTags);
            session()->flash('success', 'Blog updated successfully.');
        } else {
            $blog = Blog::create($data);
            $blog->tags()->sync($this->selectedTags);
            session()->flash('success', 'Blog created successfully.');
        }

        return redirect()->route('admin.blogs.index');
    }

    public function removeImage()
    {
        if ($this->existingImage) {
            Storage::delete($this->existingImage);
            $this->blog->update(['image' => null]);
            $this->existingImage = '';
        }
        $this->image = null;
    }

    public function render()
    {
        return view('livewire.admin.blog-form', [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }
}
