@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Edit Testimonial</h1>
            <p class="text-[15px] text-slate-500 mt-1">Update client testimonial details.</p>
        </div>

        <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 border border-slate-300 text-slate-700 rounded-lg text-[12px] font-medium bg-white hover:bg-slate-50">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Testimonials
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6">
        <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-[12px] font-medium text-slate-700 mb-2">Client Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $testimonial->name) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Enter client name">
                    @error('name')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title" class="block text-[12px] font-medium text-slate-700 mb-2">Title/Designation</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $testimonial->title) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="e.g., CEO, Project Manager">
                    @error('title')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="image" class="block text-[12px] font-medium text-slate-700 mb-2">Profile Image</label>
                <div class="relative border-2 border-dashed border-slate-300 rounded-lg p-6 text-center hover:border-slate-400 transition cursor-pointer" id="imageDropZone">
                    <input id="image" name="image" type="file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(event)">
                    <div id="imagePreview" class="{{ $testimonial->image ? '' : 'hidden' }}">
                        <img id="previewImg" src="{{ $testimonial->image ? asset($testimonial->image) : '' }}" alt="Preview" class="max-h-32 mx-auto rounded-lg">
                    </div>
                    <div id="imageEmpty" class="{{ $testimonial->image ? 'hidden' : '' }}">
                        <i data-lucide="image" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
                        <p class="text-[13px] text-slate-600 font-medium">Drag and drop or click to upload</p>
                        <p class="text-[11px] text-slate-400 mt-1">JPEG, PNG, GIF up to 2MB</p>
                    </div>
                </div>
                @error('image')
                    <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="note" class="block text-[12px] font-medium text-slate-700 mb-2">Testimonial Message</label>
                <textarea id="note" name="note" rows="6" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Enter testimonial message">{{ old('note', $testimonial->note) }}</textarea>
                @error('note')
                    <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-[12px] font-medium text-slate-700 mb-2">Status</label>
                <select id="status" name="status" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    <option value="active" {{ old('status', $testimonial->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $testimonial->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center h-10 px-4 border border-slate-300 rounded-lg text-[12px] font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Update Testimonial
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('imageEmpty').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    const dropZone = document.getElementById('imageDropZone');
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-slate-500');
    });
    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-slate-500');
    });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-slate-500');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            document.getElementById('image').files = files;
            previewImage({ target: { files } });
        }
    });
</script>

@endsection
