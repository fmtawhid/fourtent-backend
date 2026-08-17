@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Type</h1>
            <p class="text-[15px] text-slate-500 mt-1">Manage your portfolio types and categories.</p>
        </div>

        <a href="{{ route('admin.types.create') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Type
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
                <h3 class="text-[16px] font-semibold text-slate-900">Type List</h3>
                <p class="text-[13px] text-slate-500 mt-1">Create, update, and delete project types.</p>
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
                    @forelse($types as $type)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $types->firstItem() + $loop->index }}</span></td>
                            <td class="px-5 py-4"><span class="text-[13px] font-semibold text-slate-800">{{ $type->name }}</span></td>
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $type->created_at->format('d M Y') }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.types.edit', $type->id) }}" title="Edit" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-blue-50 hover:text-blue-500 transition">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <form action="{{ route('admin.types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this type?')">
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
                                        <i data-lucide="layers-3" class="w-6 h-6 text-slate-400"></i>
                                    </div>
                                    <h3 class="text-[14px] font-semibold text-slate-800">No types found</h3>
                                    <p class="text-[12px] text-slate-400 mt-1 mb-4">Create your first portfolio type.</p>
                                    <a href="{{ route('admin.types.create') }}" class="inline-flex items-center gap-2 px-4 h-9 bg-[#303035] text-white rounded-lg text-[11px] font-medium hover:bg-[#222226]">
                                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        Create Type
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($types->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-[12px] text-slate-500">
                    Showing
                    <span class="font-medium text-slate-700">{{ $types->firstItem() }}</span>
                    to
                    <span class="font-medium text-slate-700">{{ $types->lastItem() }}</span>
                    of
                    <span class="font-medium text-slate-700">{{ $types->total() }}</span>
                    types
                </p>
                <div class="type-pagination">{{ $types->links() }}</div>
            </div>
        @endif
    </div>
</section>

<style>
    .type-pagination nav { display: flex; align-items: center; }
    .type-pagination svg { width: 16px; height: 16px; }
    .type-pagination nav > div:first-child { display: none; }
    .type-pagination nav > div:last-child > span,
    .type-pagination nav > div:last-child > a { display: flex; align-items: center; gap: 4px; }
    .type-pagination a,
    .type-pagination span { font-size: 12px; }
</style>

@endsection
