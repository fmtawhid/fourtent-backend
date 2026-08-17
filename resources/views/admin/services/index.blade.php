@extends('layouts.admin-master')

@section('content')
<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Services</h1>
            <p class="text-[15px] text-slate-500 mt-1">Manage all your services and service items.</p>
        </div>

        <a href="{{ route('admin.services.create') }}"
           class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Service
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
                    <p class="text-[13px] text-slate-500">Total Services</p>
                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">{{ $services->total() }}</h2>
                </div>
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">
                    <i data-lucide="briefcase-business" class="w-5 h-5 text-white"></i>
                </div>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                <p class="text-[13px] text-slate-500">All services</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="p-4 flex items-start justify-between">
                <div>
                    <p class="text-[13px] text-slate-500">Active</p>
                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">{{ \App\Models\Service::where('status', true)->count() }}</h2>
                </div>
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">
                    <i data-lucide="check-circle" class="w-5 h-5 text-white"></i>
                </div>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                <p class="text-[13px] text-green-500 font-medium">Live services</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="p-4 flex items-start justify-between">
                <div>
                    <p class="text-[13px] text-slate-500">Inactive</p>
                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">{{ \App\Models\Service::where('status', false)->count() }}</h2>
                </div>
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">
                    <i data-lucide="circle-off" class="w-5 h-5 text-white"></i>
                </div>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                <p class="text-[13px] text-slate-500">Hidden services</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <div class="p-4 flex items-start justify-between">
                <div class="min-w-0">
                    <p class="text-[13px] text-slate-500">Latest Service</p>
                    <h2 class="text-[17px] font-bold text-slate-900 mt-2 truncate">{{ $services->first()?->name ?? 'No service yet' }}</h2>
                </div>
                <div class="w-12 h-12 flex-shrink-0 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">
                    <i data-lucide="newspaper" class="w-5 h-5 text-white"></i>
                </div>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                <p class="text-[13px] text-slate-500">
                    @if($services->first())
                        {{ $services->first()->created_at->format('d M Y') }}
                    @else
                        No services available
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-[16px] font-semibold text-slate-900">Service List</h3>
                <p class="text-[13px] text-slate-500 mt-1">Manage all services from here.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">#</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Service</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Slug</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Items</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-right text-[11px] font-semibold uppercase tracking-wide text-slate-500">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($services as $service)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $services->firstItem() + $loop->index }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3 min-w-[260px]">
                                    <div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center text-xl text-slate-600">
                                        <i data-lucide="briefcase-business" class="w-5 h-5"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[13px] font-semibold text-slate-900 truncate">{{ $service->name }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ \Illuminate\Support\Str::limit($service->short_description, 55) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500 max-w-[180px] truncate block">{{ $service->slug }}</span></td>
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-600">{{ $service->service_items_count }}</span></td>
                            <td class="px-5 py-4">
                                @if($service->status)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-medium bg-green-100 text-green-700">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600">Inactive</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.services.show', $service->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('admin.services.edit', $service->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-red-200 text-red-600 hover:bg-red-50">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center">
                                        <i data-lucide="briefcase-business" class="w-6 h-6 text-slate-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-[15px] font-semibold text-slate-800">No services yet</h4>
                                        <p class="text-[12px] text-slate-500 mt-1">Add your first service to get started.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-[12px] text-slate-500">
                    Showing <span class="font-medium text-slate-700">{{ $services->firstItem() }}</span> to <span class="font-medium text-slate-700">{{ $services->lastItem() }}</span> of <span class="font-medium text-slate-700">{{ $services->total() }}</span> services
                </p>
                <div class="service-pagination">
                    {{ $services->links() }}
                </div>
            </div>
        @endif
    </div>
</section>

<style>
    .service-pagination nav { display: flex; align-items: center; }
    .service-pagination svg { width: 16px; height: 16px; }
    .service-pagination nav > div:first-child { display: none; }
    .service-pagination nav > div:last-child > span,
    .service-pagination nav > div:last-child > a { display: flex; align-items: center; gap: 4px; }
    .service-pagination a, .service-pagination span { font-size: 12px; }
</style>
@endsection
