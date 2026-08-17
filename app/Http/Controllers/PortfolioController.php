<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::with('type')->latest()->paginate(10);

        return view('admin.portfolio.index', compact('portfolios'));
    }

    public function create()
    {
        $types = Type::orderBy('name')->get();

        return view('admin.portfolio.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type_id' => 'required|exists:types,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keywords' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $portfolio = new Portfolio();
        $portfolio->type_id = $request->type_id;
        $portfolio->name = $request->name;
        $portfolio->slug = $this->generateUniqueSlug($request->name);
        $portfolio->keywords = $request->keywords;
        $portfolio->description = $request->description;
        $portfolio->status = $request->status;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('img/portfolio'), $imageName);
            $portfolio->image = 'img/portfolio/' . $imageName;
        }

        $portfolio->save();

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio created successfully.');
    }

    public function show(Portfolio $portfolio)
    {
        $portfolio->load('type');

        return view('admin.portfolio.show', compact('portfolio'));
    }

    public function edit(Portfolio $portfolio)
    {
        $types = Type::orderBy('name')->get();

        return view('admin.portfolio.edit', compact('portfolio', 'types'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $request->validate([
            'type_id' => 'required|exists:types,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keywords' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $portfolio->type_id = $request->type_id;
        $portfolio->name = $request->name;
        $portfolio->keywords = $request->keywords;
        $portfolio->description = $request->description;
        $portfolio->status = $request->status;

        if ($portfolio->isDirty('name')) {
            $portfolio->slug = $this->generateUniqueSlug($request->name, $portfolio->id);
        }

        if ($request->hasFile('image')) {
            if ($portfolio->image && file_exists(public_path($portfolio->image))) {
                unlink(public_path($portfolio->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('img/portfolio'), $imageName);
            $portfolio->image = 'img/portfolio/' . $imageName;
        }

        $portfolio->save();

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio updated successfully.');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->image && file_exists(public_path($portfolio->image))) {
            unlink(public_path($portfolio->image));
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio deleted successfully.');
    }

    private function generateUniqueSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (Portfolio::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
