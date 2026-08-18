<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::with('values')->first();

        if (! $about) {
            $about = About::create(['status' => 'active']);
        }

        return redirect()->route('admin.abouts.edit', $about);
    }

    public function create()
    {
        $about = About::first();

        if ($about) {
            return redirect()->route('admin.abouts.edit', $about);
        }

        return view('admin.abouts.create');
    }

    public function store(Request $request)
    {
        $about = About::firstOrCreate([], ['status' => 'active']);

        return $this->saveAboutData($request, $about, 'About page created successfully.');
    }

    public function edit(About $about)
    {
        return view('admin.abouts.edit', compact('about'));
    }

    public function update(Request $request, About $about)
    {
        return $this->saveAboutData($request, $about, 'About page updated successfully.');
    }

    public function destroy(About $about)
    {
        if ($about->image && file_exists(public_path($about->image))) {
            unlink(public_path($about->image));
        }

        if ($about->image_one && file_exists(public_path($about->image_one))) {
            unlink(public_path($about->image_one));
        }

        $about->delete();

        return redirect()->route('admin.abouts.index')->with('success', 'About page deleted successfully.');
    }

    private function saveAboutData(Request $request, About $about, string $successMessage)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'subtitle1' => 'nullable|string|max:255',
            'title1' => 'nullable|string|max:255',
            'description1' => 'nullable|string',
            'image_one' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'subtitle2' => 'nullable|string|max:255',
            'title2' => 'nullable|string|max:255',
            'description2' => 'nullable|string',
            'counter1' => 'nullable|string|max:50',
            'counter2' => 'nullable|string|max:50',
            'counter3' => 'nullable|string|max:50',
            'counter4' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'value_title.*' => 'nullable|string|max:255',
            'value_description.*' => 'nullable|string',
        ]);

        $about->fill([
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'subtitle1' => $validated['subtitle1'] ?? null,
            'title1' => $validated['title1'] ?? null,
            'description1' => $validated['description1'] ?? null,
            'subtitle2' => $validated['subtitle2'] ?? null,
            'title2' => $validated['title2'] ?? null,
            'description2' => $validated['description2'] ?? null,
            'counter1' => $validated['counter1'] ?? null,
            'counter2' => $validated['counter2'] ?? null,
            'counter3' => $validated['counter3'] ?? null,
            'counter4' => $validated['counter4'] ?? null,
            'status' => $validated['status'],
        ]);

        if ($request->hasFile('image')) {
            if ($about->image && file_exists(public_path($about->image))) {
                unlink(public_path($about->image));
            }

            $about->image = $this->upload($request->file('image'), 'img/about');
        }

        if ($request->hasFile('image_one')) {
            if ($about->image_one && file_exists(public_path($about->image_one))) {
                unlink(public_path($about->image_one));
            }

            $about->image_one = $this->upload($request->file('image_one'), 'img/about');
        }

        $about->save();

        $about->values()->delete();

        $titles = $request->input('value_title', []);
        $descriptions = $request->input('value_description', []);

        foreach ($titles as $index => $title) {
            $title = trim((string) $title);
            $description = trim((string) ($descriptions[$index] ?? ''));

            if ($title === '' && $description === '') {
                continue;
            }

            $about->values()->create([
                'title' => $title,
                'description' => $description,
                'sort_order' => $index,
            ]);
        }

        return redirect()->route('admin.abouts.index')->with('success', $successMessage);
    }

    private function upload($file, $path)
    {
        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path($path), $filename);

        return $path . '/' . $filename;
    }
}
