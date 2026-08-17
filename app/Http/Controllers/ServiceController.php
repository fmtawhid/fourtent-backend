<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index()
    {
        $services = Service::withCount('serviceItems')->latest()->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $portfolios = Portfolio::orderBy('name')->get();

        return view('admin.services.create', compact('portfolios'));
    }

    /**
     * Store a newly created service.
     */
    public function store(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:100',
            'name' => 'required|string|max:255|unique:services,name',
            'short_description' => 'required|string',
            'heading' => 'required|string|max:255',
            'status' => 'required|boolean',
            'portfolios' => 'nullable|array',
            'portfolios.*' => 'exists:portfolios,id',
            'service_items' => 'nullable|array',
            'service_items.*.tag' => 'nullable|string|max:255',
            'service_items.*.name' => 'required_with:service_items|string|max:255',
            'service_items.*.description' => 'nullable|string',
            'service_items.*.image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'service_items.*.sort_order' => 'nullable|integer',
            'service_items.*.status' => 'nullable|boolean',
        ]);

        $service = Service::create([
            'icon' => $request->icon,
            'name' => $request->name,
            'slug' => $this->generateUniqueSlug($request->name),
            'short_description' => $request->short_description,
            'heading' => $request->heading,
            'status' => (bool) $request->boolean('status'),
        ]);

        if ($request->has('portfolios') && ! empty($request->portfolios)) {
            $service->portfolios()->sync($request->portfolios);
        }

        $this->saveServiceItems($service, $request);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        $service->load('serviceItems', 'portfolios');

        return view('admin.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        $service->load('serviceItems');
        $portfolios = Portfolio::orderBy('name')->get();
        $selectedPortfolios = $service->portfolios()->pluck('portfolios.id')->toArray();

        return view('admin.services.edit', compact('service', 'portfolios', 'selectedPortfolios'));
    }

    /**
     * Update the specified service.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'icon' => 'required|string|max:100',
            'name' => ['required', 'string', 'max:255', Rule::unique('services', 'name')->ignore($service->id)],
            'short_description' => 'required|string',
            'heading' => 'required|string|max:255',
            'status' => 'required|boolean',
            'portfolios' => 'nullable|array',
            'portfolios.*' => 'exists:portfolios,id',
            'service_items' => 'nullable|array',
            'service_items.*.tag' => 'nullable|string|max:255',
            'service_items.*.name' => 'required_with:service_items|string|max:255',
            'service_items.*.description' => 'nullable|string',
            'service_items.*.image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'service_items.*.sort_order' => 'nullable|integer',
            'service_items.*.status' => 'nullable|boolean',
        ]);

        $service->icon = $request->icon;
        $service->name = $request->name;

        if ($service->isDirty('name')) {
            $service->slug = $this->generateUniqueSlug($request->name, $service->id);
        }

        $service->short_description = $request->short_description;
        $service->heading = $request->heading;
        $service->status = (bool) $request->boolean('status');
        $service->save();

        if ($request->has('portfolios')) {
            $service->portfolios()->sync($request->portfolios ?? []);
        }

        $this->saveServiceItems($service, $request);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified service.
     */
    public function destroy(Service $service)
    {
        $service->serviceItems()->delete();
        $service->portfolios()->detach();
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }

    /**
     * Save service items from the request.
     */
    protected function saveServiceItems(Service $service, Request $request): void
    {
        $items = $request->input('service_items', []);
        $submittedIds = [];

        foreach ($items as $index => $item) {
            $itemName = trim((string) ($item['name'] ?? ''));
            $tag = trim((string) ($item['tag'] ?? ''));
            $description = trim((string) ($item['description'] ?? ''));

            if ($itemName === '' && $tag === '' && $description === '' && ! isset($item['image']) && ! ($item['id'] ?? null)) {
                continue;
            }

            $serviceItemData = [
                'tag' => $tag,
                'name' => $itemName,
                'description' => $description,
                'sort_order' => (int) ($item['sort_order'] ?? ($index + 1)),
                'status' => isset($item['status']) ? (bool) $item['status'] : true,
            ];

            $file = $request->file('service_items.' . $index . '.image');
            if ($file) {
                $serviceItemData['image'] = $this->uploadServiceItemImage($file);
            }

            if (! empty($item['id'])) {
                $serviceItem = $service->serviceItems()->find($item['id']);
                if ($serviceItem) {
                    $submittedIds[] = (int) $item['id'];
                    if ($file === null && empty($serviceItem->image) && ! empty($item['existing_image'])) {
                        $serviceItemData['image'] = $item['existing_image'];
                    }
                    $serviceItem->update($serviceItemData);
                    continue;
                }
            }

            $serviceItem = $service->serviceItems()->create($serviceItemData);
            $submittedIds[] = $serviceItem->id;
        }

        $service->serviceItems()->whereNotIn('id', $submittedIds)->delete();
    }

    /**
     * Upload a service item image to the public folder.
     */
    protected function uploadServiceItemImage($file): string
    {
        $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

        $destination = public_path('img/service-items');

        if (! is_dir($destination)) {
            mkdir($destination, 0777, true);
        }

        $file->move($destination, $fileName);

        return 'img/service-items/' . $fileName;
    }

    /**
     * Generate a unique slug.
     */
    private function generateUniqueSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Service::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
