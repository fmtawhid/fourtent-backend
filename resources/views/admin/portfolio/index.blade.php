@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Portfolio</h1>
            <p class="text-[15px] text-slate-500 mt-1">Manage your portfolio items, project types, and image gallery.</p>
        </div>

        <a href="{{ route('admin.portfolios.create') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Portfolio
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 px-4 py-3 bg-green-50 border border-green-200 rounded-lg">
            <i data-lucide="circle-check" class="w-5 h-5 text-green-500"></i>
            <p class="text-[13px] text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="p-4 flex items-start justify-between">
                <div>
                    <p class="text-[13px] text-slate-500">Total Portfolio</p>
                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">{{ $portfolios->total() }}</h2>
                </div>
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">
                    <i data-lucide="folder-kanban" class="w-5 h-5 text-white"></i>
                </div>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                <p class="text-[13px] text-slate-500">All items</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="p-4 flex items-start justify-between">
                <div>
                    <p class="text-[13px] text-slate-500">Active</p>
                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">{{ \App\Models\Portfolio::where('status', 'active')->count() }}</h2>
                </div>
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">
                    <i data-lucide="check-circle" class="w-5 h-5 text-white"></i>
                </div>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                <p class="text-[13px] text-green-500 font-medium">Visible on website</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="p-4 flex items-start justify-between">
                <div>
                    <p class="text-[13px] text-slate-500">Inactive</p>
                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">{{ \App\Models\Portfolio::where('status', 'inactive')->count() }}</h2>
                </div>
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">
                    <i data-lucide="slash" class="w-5 h-5 text-white"></i>
                </div>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                <p class="text-[13px] text-slate-500">Not published</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="p-4 flex items-start justify-between">
                <div class="min-w-0">
                    <p class="text-[13px] text-slate-500">Latest Item</p>
                    <h2 class="text-[17px] font-bold text-slate-900 mt-2 truncate">{{ $portfolios->first()?->name ?? 'No item yet' }}</h2>
                </div>
                <div class="w-12 h-12 flex-shrink-0 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">
                    <i data-lucide="briefcase-business" class="w-5 h-5 text-white"></i>
                </div>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                <p class="text-[13px] text-slate-500">
                    @if($portfolios->first())
                        {{ $portfolios->first()->created_at->format('d M Y') }}
                    @else
                        No items available
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-[16px] font-semibold text-slate-900">Portfolio Items</h3>
                <p class="text-[13px] text-slate-500 mt-1">Manage all your portfolio items.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">#</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Project</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Type</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Keywords</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-right text-[11px] font-semibold uppercase tracking-wide text-slate-500">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($portfolios as $portfolio)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $portfolios->firstItem() + $loop->index }}</span></td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3 min-w-[220px]">
                                    <div class="w-14 h-12 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                                        @if($portfolio->image)
                                            <img src="{{ asset($portfolio->image) }}" alt="{{ $portfolio->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i data-lucide="image" class="w-5 h-5 text-slate-400"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <a href="{{ route('admin.portfolios.show', $portfolio->id) }}" class="text-[13px] font-semibold text-slate-800 hover:text-pink-500 transition line-clamp-1">
                                            {{ $portfolio->name }}
                                        </a>
                                        <p class="text-[11px] text-slate-400 mt-1">Portfolio ID #{{ $portfolio->id }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-[12px] text-slate-600">{{ $portfolio->type?->name ?? 'N/A' }}</span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-[12px] text-slate-500 max-w-[200px] truncate block">{{ $portfolio->keywords ?? 'No keywords' }}</span>
                            </td>

                            <td class="px-5 py-4">
                                @if($portfolio->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-50 text-green-600 text-[11px] font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-[11px] font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.portfolios.show', $portfolio->id) }}" title="View" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <a href="{{ route('admin.portfolios.edit', $portfolio->id) }}" title="Edit" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-blue-50 hover:text-blue-500 transition">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <form action="{{ route('admin.portfolios.destroy', $portfolio->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this portfolio item?')">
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
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                                        <i data-lucide="folder-open" class="w-6 h-6 text-slate-400"></i>
                                    </div>
                                    <h3 class="text-[14px] font-semibold text-slate-800">No portfolio items found</h3>
                                    <p class="text-[12px] text-slate-400 mt-1 mb-4">Start by adding your first portfolio project.</p>
                                    <a href="{{ route('admin.portfolios.create') }}" class="inline-flex items-center gap-2 px-4 h-9 bg-[#303035] text-white rounded-lg text-[11px] font-medium hover:bg-[#222226]">
                                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        Create Portfolio
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($portfolios->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-[12px] text-slate-500">
                    Showing
                    <span class="font-medium text-slate-700">{{ $portfolios->firstItem() }}</span>
                    to
                    <span class="font-medium text-slate-700">{{ $portfolios->lastItem() }}</span>
                    of
                    <span class="font-medium text-slate-700">{{ $portfolios->total() }}</span>
                    portfolio items
                </p>
                <div class="portfolio-pagination">{{ $portfolios->links() }}</div>
            </div>
        @endif
    </div>
</section>

<style>
    .portfolio-pagination nav { display: flex; align-items: center; }
    .portfolio-pagination svg { width: 16px; height: 16px; }
    .portfolio-pagination nav > div:first-child { display: none; }
    .portfolio-pagination nav > div:last-child > span,
    .portfolio-pagination nav > div:last-child > a { display: flex; align-items: center; gap: 4px; }
    .portfolio-pagination a,
    .portfolio-pagination span { font-size: 12px; }
</style>

@endsection
