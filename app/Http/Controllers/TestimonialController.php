<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(10);

        return view('admin.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonial.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'required|string|max:255',
            'note' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->only('name', 'title', 'note', 'status');

        /*
        |--------------------------------------------------------------------------
        | Upload Testimonial Image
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

            // Save image to public/img/testimonial
            $image->move(public_path('img/testimonial'), $imageName);
            $data['image'] = 'img/testimonial/' . $imageName;
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial created successfully.');
    }

    public function show(Testimonial $testimonial)
    {
        return view('admin.testimonial.show', compact('testimonial'));
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonial.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'required|string|max:255',
            'note' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->only('name', 'title', 'note', 'status');

        /*
        |--------------------------------------------------------------------------
        | Update Testimonial Image
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('image')) {
            // Delete old image
            if ($testimonial->image && file_exists(public_path($testimonial->image))) {
                unlink(public_path($testimonial->image));
            }

            $image = $request->file('image');

            $imageName = time() . '_' . Str::slug(
                pathinfo(
                    $image->getClientOriginalName(),
                    PATHINFO_FILENAME
                )
            ) . '.' . $image->getClientOriginalExtension();

            // Save new image to public/img/testimonial
            $image->move(public_path('img/testimonial'), $imageName);
            $data['image'] = 'img/testimonial/' . $imageName;
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        /*
        |--------------------------------------------------------------------------
        | Delete Testimonial Image
        |--------------------------------------------------------------------------
        */
        if ($testimonial->image && file_exists(public_path($testimonial->image))) {
            unlink(public_path($testimonial->image));
        }

        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}
