@extends('layouts.admin-master')

@section('content')
<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Edit Service</h1>
            <p class="text-[15px] text-slate-500 mt-1">Update the service details and its service items.</p>
        </div>

        <a href="{{ route('admin.services.index') }}"
           class="inline-flex items-center justify-center gap-2 h-10 px-5 border border-slate-300 text-slate-700 rounded-lg text-[12px] font-medium bg-white hover:bg-slate-50">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Services
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6">
        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div>
                    <label for="icon" class="block text-[12px] font-medium text-slate-700 mb-2">Icon</label>
                    <input id="icon" name="icon" type="text" value="{{ old('icon', $service->icon) }}"
                           class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    @error('icon')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block text-[12px] font-medium text-slate-700 mb-2">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $service->name) }}"
                           class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    @error('name')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="short_description" class="block text-[12px] font-medium text-slate-700 mb-2">Short Description</label>
                    <textarea id="short_description" name="short_description" rows="4"
                              class="w-full px-3 py-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">{{ old('short_description', $service->short_description) }}</textarea>
                    @error('short_description')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="heading" class="block text-[12px] font-medium text-slate-700 mb-2">Heading</label>
                    <input id="heading" name="heading" type="text" value="{{ old('heading', $service->heading) }}"
                           class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    @error('heading')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-[12px] font-medium text-slate-700 mb-2">Status</label>
                    <select id="status" name="status"
                            class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        <option value="1" {{ old('status', $service->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $service->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-2">Related Portfolios</label>
                    <select name="portfolios[]" multiple
                            class="w-full min-h-[120px] px-3 py-2 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        @foreach($portfolios as $portfolio)
                            <option value="{{ $portfolio->id }}" {{ in_array($portfolio->id, old('portfolios', $selectedPortfolios)) ? 'selected' : '' }}>
                                {{ $portfolio->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('portfolios')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="border border-slate-200 rounded-xl p-4 mt-8">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-[16px] font-semibold text-slate-900">Service Items</h3>
                        <p class="text-[12px] text-slate-500 mt-1">Manage item rows and upload images.</p>
                    </div>
                    <button type="button" id="add-service-item"
                            class="inline-flex items-center justify-center gap-2 h-9 px-4 bg-[#303035] text-white rounded-lg text-[12px] font-medium">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Add Item
                    </button>
                </div>

                <div id="service-items-wrapper" class="space-y-4">
                    @forelse($service->serviceItems as $index => $serviceItem)
                        <div class="service-item-row border border-slate-200 rounded-lg p-4 bg-slate-50">
                            <input type="hidden" name="service_items[{{ $index }}][id]" value="{{ $serviceItem->id }}">
                            <div class="grid grid-cols-1 lg:grid-cols-7 gap-3 items-end">
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Tag</label>
                                    <input type="text" name="service_items[{{ $index }}][tag]" value="{{ old('service_items.' . $index . '.tag', $serviceItem->tag) }}"
                                           class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Name</label>
                                    <input type="text" name="service_items[{{ $index }}][name]" value="{{ old('service_items.' . $index . '.name', $serviceItem->name) }}"
                                           class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                                </div>
                                <div class="lg:col-span-2">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Description</label>
                                    <textarea name="service_items[{{ $index }}][description]" rows="2"
                                              class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px]">{{ old('service_items.' . $index . '.description', $serviceItem->description) }}</textarea>
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Sort</label>
                                    <input type="number" name="service_items[{{ $index }}][sort_order]" value="{{ old('service_items.' . $index . '.sort_order', $serviceItem->sort_order) }}"
                                           class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Image</label>
                                    @if($serviceItem->image)
                                        <div class="mb-2 rounded-md overflow-hidden border border-slate-200 w-full h-10">
                                            <img src="{{ asset($serviceItem->image) }}" alt="{{ $serviceItem->name }}" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                    <input type="file" name="service_items[{{ $index }}][image]" accept="image/*"
                                           class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px] file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-2 file:py-1 file:text-[11px]">
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Status</label>
                                    <select name="service_items[{{ $index }}][status]" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                                        <option value="1" {{ old('service_items.' . $index . '.status', $serviceItem->status) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('service_items.' . $index . '.status', $serviceItem->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="lg:col-span-1">
                                    <button type="button" class="remove-service-item w-full h-10 border border-red-200 text-red-600 rounded-lg text-[12px] font-medium hover:bg-red-50">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="service-item-row border border-slate-200 rounded-lg p-4 bg-slate-50">
                            <div class="grid grid-cols-1 lg:grid-cols-7 gap-3 items-end">
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Tag</label>
                                    <input type="text" name="service_items[0][tag]" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Name</label>
                                    <input type="text" name="service_items[0][name]" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                                </div>
                                <div class="lg:col-span-2">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Description</label>
                                    <textarea name="service_items[0][description]" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px]"></textarea>
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Sort</label>
                                    <input type="number" name="service_items[0][sort_order]" value="1" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Image</label>
                                    <input type="file" name="service_items[0][image]" accept="image/*" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px] file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-2 file:py-1 file:text-[11px]">
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[11px] font-medium text-slate-700 mb-2">Status</label>
                                    <select name="service_items[0][status]" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                                <div class="lg:col-span-1">
                                    <button type="button" class="remove-service-item w-full h-10 border border-red-200 text-red-600 rounded-lg text-[12px] font-medium hover:bg-red-50">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.services.index') }}" class="inline-flex items-center justify-center h-10 px-4 border border-slate-300 rounded-lg text-[12px] font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Update Service
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let serviceItemIndex = {{ $service->serviceItems->count() }};

        const wrapper = document.getElementById('service-items-wrapper');
        const addButton = document.getElementById('add-service-item');

        addButton.addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'service-item-row border border-slate-200 rounded-lg p-4 bg-slate-50';
            row.innerHTML = `
                <div class="grid grid-cols-1 lg:grid-cols-7 gap-3 items-end">
                    <div class="lg:col-span-1">
                        <label class="block text-[11px] font-medium text-slate-700 mb-2">Tag</label>
                        <input type="text" name="service_items[${serviceItemIndex}][tag]" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                    </div>
                    <div class="lg:col-span-1">
                        <label class="block text-[11px] font-medium text-slate-700 mb-2">Name</label>
                        <input type="text" name="service_items[${serviceItemIndex}][name]" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                    </div>
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-medium text-slate-700 mb-2">Description</label>
                        <textarea name="service_items[${serviceItemIndex}][description]" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px]"></textarea>
                    </div>
                    <div class="lg:col-span-1">
                        <label class="block text-[11px] font-medium text-slate-700 mb-2">Sort</label>
                        <input type="number" name="service_items[${serviceItemIndex}][sort_order]" value="${serviceItemIndex + 1}" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                    </div>
                    <div class="lg:col-span-1">
                        <label class="block text-[11px] font-medium text-slate-700 mb-2">Image</label>
                        <input type="file" name="service_items[${serviceItemIndex}][image]" accept="image/*" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px] file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-2 file:py-1 file:text-[11px]">
                    </div>
                    <div class="lg:col-span-1">
                        <label class="block text-[11px] font-medium text-slate-700 mb-2">Status</label>
                        <select name="service_items[${serviceItemIndex}][status]" class="w-full h-10 px-3 border border-slate-300 rounded-lg text-[13px]">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="lg:col-span-1">
                        <button type="button" class="remove-service-item w-full h-10 border border-red-200 text-red-600 rounded-lg text-[12px] font-medium hover:bg-red-50">
                            Remove
                        </button>
                    </div>
                </div>
            `;

            wrapper.appendChild(row);
            serviceItemIndex++;
        });

        document.addEventListener('click', function (event) {
            if (event.target.closest('.remove-service-item')) {
                const row = event.target.closest('.service-item-row');
                const rows = document.querySelectorAll('.service-item-row');
                if (rows.length > 1) {
                    row.remove();
                }
            }
        });
    });
</script>
@endsection
