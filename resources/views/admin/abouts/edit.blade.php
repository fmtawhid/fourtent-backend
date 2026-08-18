@extends('layouts.admin-master')

@section('content')
<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Edit About Page</h1>
            <p class="text-[15px] text-slate-500 mt-1">Update the content displayed on the About page.</p>
        </div>
        <a href="{{ route('admin.abouts.index') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 border border-slate-300 text-slate-700 rounded-lg text-[12px] font-medium bg-white hover:bg-slate-50">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6">
        <form action="{{ route('admin.abouts.update', $about) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div class="lg:col-span-2">
                    <label for="title" class="block text-[12px] font-medium text-slate-700 mb-2">Main Title</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $about->title) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="One of the fastest growing agency">
                    @error('title') <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="description" class="block text-[12px] font-medium text-slate-700 mb-2">Main Description</label>
                    <textarea id="description" name="description" rows="4" class="w-full px-3 py-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Write the main intro paragraph...">{{ old('description', $about->description) }}</textarea>
                    @error('description') <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="image" class="block text-[12px] font-medium text-slate-700 mb-2">Main Image</label>
                    @if($about->image)
                        <div class="mb-3">
                            <img src="{{ asset($about->image) }}" alt="Main image" class="h-24 rounded-lg object-cover border border-slate-200">
                        </div>
                    @endif
                    <input id="image" name="image" type="file" accept="image/*" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-[12px] file:font-medium file:text-slate-700">
                    @error('image') <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="subtitle1" class="block text-[12px] font-medium text-slate-700 mb-2">Subtitle 1</label>
                    <input id="subtitle1" name="subtitle1" type="text" value="{{ old('subtitle1', $about->subtitle1) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="featured case study">
                </div>

                <div>
                    <label for="title1" class="block text-[12px] font-medium text-slate-700 mb-2">Title 1</label>
                    <input id="title1" name="title1" type="text" value="{{ old('title1', $about->title1) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Building software for world changers">
                </div>

                <div class="lg:col-span-2">
                    <label for="description1" class="block text-[12px] font-medium text-slate-700 mb-2">Description 1</label>
                    <textarea id="description1" name="description1" rows="4" class="w-full px-3 py-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Write section one text here...">{{ old('description1', $about->description1) }}</textarea>
                </div>

                <div class="lg:col-span-2">
                    <label for="image_one" class="block text-[12px] font-medium text-slate-700 mb-2">Image One</label>
                    @if($about->image_one)
                        <div class="mb-3">
                            <img src="{{ asset($about->image_one) }}" alt="Section image" class="h-24 rounded-lg object-cover border border-slate-200">
                        </div>
                    @endif
                    <input id="image_one" name="image_one" type="file" accept="image/*" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-[12px] file:font-medium file:text-slate-700">
                </div>

                <div>
                    <label for="subtitle2" class="block text-[12px] font-medium text-slate-700 mb-2">Subtitle 2</label>
                    <input id="subtitle2" name="subtitle2" type="text" value="{{ old('subtitle2', $about->subtitle2) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="experts in field">
                </div>

                <div>
                    <label for="title2" class="block text-[12px] font-medium text-slate-700 mb-2">Title 2</label>
                    <input id="title2" name="title2" type="text" value="{{ old('title2', $about->title2) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="What makes Fourtent special?">
                </div>

                <div class="lg:col-span-2">
                    <label for="description2" class="block text-[12px] font-medium text-slate-700 mb-2">Description 2</label>
                    <textarea id="description2" name="description2" rows="3" class="w-full px-3 py-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Write the second info paragraph...">{{ old('description2', $about->description2) }}</textarea>
                </div>

                <div>
                    <label for="counter1" class="block text-[12px] font-medium text-slate-700 mb-2">Counter 1</label>
                    <input id="counter1" name="counter1" type="text" value="{{ old('counter1', $about->counter1) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="4">
                </div>

                <div>
                    <label for="counter2" class="block text-[12px] font-medium text-slate-700 mb-2">Counter 2</label>
                    <input id="counter2" name="counter2" type="text" value="{{ old('counter2', $about->counter2) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="250">
                </div>

                <div>
                    <label for="counter3" class="block text-[12px] font-medium text-slate-700 mb-2">Counter 3</label>
                    <input id="counter3" name="counter3" type="text" value="{{ old('counter3', $about->counter3) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="80">
                </div>

                <div>
                    <label for="counter4" class="block text-[12px] font-medium text-slate-700 mb-2">Counter 4</label>
                    <input id="counter4" name="counter4" type="text" value="{{ old('counter4', $about->counter4) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="96">
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[12px] font-medium text-slate-700 mb-2">Value Cards</label>
                    <div id="value-rows" class="space-y-3">
                        @foreach($about->values as $value)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 value-row">
                                <input type="text" name="value_title[]" value="{{ old('value_title.' . $loop->index, $value->title) }}" placeholder="Value title" class="h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700">
                                <input type="text" name="value_description[]" value="{{ old('value_description.' . $loop->index, $value->description) }}" placeholder="Value description" class="h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700">
                            </div>
                        @endforeach
                    </div>
                    <button type="button" id="add-value-row" class="mt-3 inline-flex items-center gap-2 px-3 py-2 border border-slate-300 rounded-lg text-[12px] font-medium text-slate-700 hover:bg-slate-50">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Add another value
                    </button>
                </div>

                <div>
                    <label for="status" class="block text-[12px] font-medium text-slate-700 mb-2">Status</label>
                    <select id="status" name="status" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        <option value="active" {{ old('status', $about->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $about->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.abouts.index') }}" class="inline-flex items-center justify-center h-10 px-4 border border-slate-300 rounded-lg text-[12px] font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Update About Page
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    document.getElementById('add-value-row')?.addEventListener('click', function () {
        const container = document.getElementById('value-rows');
        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 md:grid-cols-2 gap-3 value-row';
        row.innerHTML = `
            <input type="text" name="value_title[]" placeholder="Value title" class="h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700">
            <input type="text" name="value_description[]" placeholder="Value description" class="h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700">
        `;
        container.appendChild(row);
    });
</script>
@endsection
