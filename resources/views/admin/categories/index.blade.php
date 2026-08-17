@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Categories</h1>
            <p class="text-[15px] text-slate-500 mt-1">Manage blog categories and groups.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 px-4 py-3 bg-green-50 border border-green-200 rounded-lg">
            <i data-lucide="circle-check" class="w-5 h-5 text-green-500"></i>
            <p class="text-[13px] text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-[16px] font-semibold text-slate-900">Category List</h3>
                <p class="text-[13px] text-slate-500 mt-1">Create, update, and delete categories.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">#</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Name</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Created</th>
                        <th class="px-5 py-3 text-right text-[11px] font-semibold uppercase tracking-wide text-slate-500">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $categories->firstItem() + $loop->index }}</span></td>
                            <td class="px-5 py-4"><span class="text-[13px] font-semibold text-slate-800">{{ $category->name }}</span></td>
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $category->created_at->format('d M Y') }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" title="Edit" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-blue-50 hover:text-blue-500 transition">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-red-50 hover:text-red-500 transition">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                                        <i data-lucide="folder-tree" class="w-6 h-6 text-slate-400"></i>
                                    </div>
                                    <h3 class="text-[14px] font-semibold text-slate-800">No categories found</h3>
                                    <p class="text-[12px] text-slate-400 mt-1 mb-4">Create your first blog category.</p>
                                    <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 px-4 h-9 bg-[#303035] text-white rounded-lg text-[11px] font-medium hover:bg-[#222226]">
                                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        Create Category
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-[12px] text-slate-500">
                    Showing
                    <span class="font-medium text-slate-700">{{ $categories->firstItem() }}</span>
                    to
                    <span class="font-medium text-slate-700">{{ $categories->lastItem() }}</span>
                    of
                    <span class="font-medium text-slate-700">{{ $categories->total() }}</span>
                    categories
                </p>
                <div class="category-pagination">{{ $categories->links() }}</div>
            </div>
        @endif
    </div>
</section>

<style>
    .category-pagination nav { display: flex; align-items: center; }
    .category-pagination svg { width: 16px; height: 16px; }
    .category-pagination nav > div:first-child { display: none; }
    .category-pagination nav > div:last-child > span,
    .category-pagination nav > div:last-child > a { display: flex; align-items: center; gap: 4px; }
    .category-pagination a,
    .category-pagination span { font-size: 12px; }
</style>

@endsection
