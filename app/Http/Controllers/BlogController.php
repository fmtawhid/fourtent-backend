<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of blogs.
     */
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);

        return view('admin.blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new blog.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.blogs.create', compact('categories'));
    }

    /**
     * Store a newly created blog.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $blog = new Blog();

        $blog->title = $request->title;
        $blog->category_id = $request->category_id;

        // Generate unique slug
        $blog->slug = $this->generateUniqueSlug($request->title);

        $blog->description = $request->description;
        $blog->status = $request->status;

        /*
        |--------------------------------------------------------------------------
        | Upload Blog Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time() . '_' . Str::slug(
                pathinfo(
                    $image->getClientOriginalName(),
                    PATHINFO_FILENAME
                )
            ) . '.' . $image->getClientOriginalExtension();

            // Save image to public/img/blog
            $image->move(
                public_path('img/blog'),
                $imageName
            );

            // Save path in database
            $blog->image = 'img/blog/' . $imageName;
        }

        $blog->save();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    /**
     * Display the specified blog.
     */
    public function show(Blog $blog)
    {
        return view('admin.blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified blog.
     */
    public function edit(Blog $blog)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.blogs.edit', compact('blog', 'categories'));
    }

    /**
     * Update the specified blog.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $blog->title = $request->title;
        $blog->category_id = $request->category_id;

        /*
        |--------------------------------------------------------------------------
        | Generate Slug
        |--------------------------------------------------------------------------
        */

        // Only regenerate slug if title changed
        if ($blog->isDirty('title')) {
            $blog->slug = $this->generateUniqueSlug(
                $request->title,
                $blog->id
            );
        }

        $blog->description = $request->description;
        $blog->status = $request->status;

        /*
        |--------------------------------------------------------------------------
        | Update Blog Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            // Delete old image
            if (
                $blog->image &&
                file_exists(public_path($blog->image))
            ) {
                unlink(public_path($blog->image));
            }

            $image = $request->file('image');

            $imageName = time() . '_' . Str::slug(
                pathinfo(
                    $image->getClientOriginalName(),
                    PATHINFO_FILENAME
                )
            ) . '.' . $image->getClientOriginalExtension();

            // Save new image
            $image->move(
                public_path('img/blog'),
                $imageName
            );

            // Save new path
            $blog->image = 'img/blog/' . $imageName;
        }

        $blog->save();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    /**
     * Remove the specified blog.
     */
    public function destroy(Blog $blog)
    {
        /*
        |--------------------------------------------------------------------------
        | Delete Blog Image
        |--------------------------------------------------------------------------
        */

        if (
            $blog->image &&
            file_exists(public_path($blog->image))
        ) {
            unlink(public_path($blog->image));
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Blog
        |--------------------------------------------------------------------------
        */

        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }

    /**
     * Generate a unique slug.
     */
    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $slug = Str::slug($title);

        $originalSlug = $slug;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}