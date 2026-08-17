@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Edit Blog</h1>
            <p class="text-[15px] text-slate-500 mt-1">Update your blog details and content.</p>
        </div>

        <a href="{{ route('admin.blogs.index') }}"
           class="inline-flex items-center justify-center gap-2 h-10 px-5 border border-slate-300 text-slate-700 rounded-lg text-[12px] font-medium bg-white hover:bg-slate-50">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Blogs
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6">
        <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div class="lg:col-span-2">
                    <label for="title" class="block text-[12px] font-medium text-slate-700 mb-2">Title</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $blog->title) }}"
                           class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200"
                           placeholder="Enter blog title">
                    @error('title')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-[12px] font-medium text-slate-700 mb-2">Category</label>
                    <select id="category_id" name="category_id"
                            class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $blog->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="image" class="block text-[12px] font-medium text-slate-700 mb-2">Image</label>

                    @if($blog->image)
                        <div class="mb-3 overflow-hidden rounded-lg border border-slate-200 w-full max-w-[220px]">
                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" class="w-full h-32 object-cover">
                        </div>
                    @endif

                    <input id="image" name="image" type="file" accept="image/*"
                           class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-[12px] file:font-medium file:text-slate-700">
                    @error('image')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="description" class="block text-[12px] font-medium text-slate-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="10"
                              class="w-full px-3 py-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200"
                              placeholder="Write blog details here...">{{ old('description', $blog->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-[12px] font-medium text-slate-700 mb-2">Status</label>
                    <select id="status" name="status"
                            class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center justify-center h-10 px-4 border border-slate-300 rounded-lg text-[12px] font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Update Blog
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof ClassicEditor !== 'undefined') {
            ClassicEditor
                .create(document.querySelector('#description'))
                .catch(error => {
                    console.error(error);
                });
        }
    });
</script>

@endsection
