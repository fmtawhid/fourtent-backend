@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Testimonials</h1>
            <p class="text-[15px] text-slate-500 mt-1">Manage client testimonials and reviews.</p>
        </div>

        <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Testimonial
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
                <h3 class="text-[16px] font-semibold text-slate-900">Testimonial List</h3>
                <p class="text-[13px] text-slate-500 mt-1">Create, update, and delete client testimonials.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">#</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Client</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Title</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-right text-[11px] font-semibold uppercase tracking-wide text-slate-500">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($testimonials as $testimonial)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $testimonials->firstItem() + $loop->index }}</span></td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden bg-slate-100 flex-shrink-0">
                                        @if($testimonial->image)
                                            <img src="{{ asset($testimonial->image) }}" alt="{{ $testimonial->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i data-lucide="user" class="w-5 h-5 text-slate-400"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-[13px] font-semibold text-slate-800">{{ $testimonial->name }}</p>
                                        <p class="text-[11px] text-slate-500 mt-1">ID #{{ $testimonial->id }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-[12px] text-slate-600 truncate block">{{ $testimonial->title }}</span>
                            </td>

                            <td class="px-5 py-4">
                                @if($testimonial->status === 'active')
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
                                    <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" title="Edit" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-blue-50 hover:text-blue-500 transition">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this testimonial?')">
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
                            <td colspan="5" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                                        <i data-lucide="message-square" class="w-6 h-6 text-slate-400"></i>
                                    </div>
                                    <h3 class="text-[14px] font-semibold text-slate-800">No testimonials found</h3>
                                    <p class="text-[12px] text-slate-400 mt-1 mb-4">Create your first client testimonial.</p>
                                    <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center gap-2 px-4 h-9 bg-[#303035] text-white rounded-lg text-[11px] font-medium hover:bg-[#222226]">
                                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                        Create Testimonial
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($testimonials->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-[12px] text-slate-500">
                    Showing
                    <span class="font-medium text-slate-700">{{ $testimonials->firstItem() }}</span>
                    to
                    <span class="font-medium text-slate-700">{{ $testimonials->lastItem() }}</span>
                    of
                    <span class="font-medium text-slate-700">{{ $testimonials->total() }}</span>
                    testimonials
                </p>
                <div class="testimonial-pagination">{{ $testimonials->links() }}</div>
            </div>
        @endif
    </div>
</section>

<style>
    .testimonial-pagination nav { display: flex; align-items: center; }
    .testimonial-pagination svg { width: 16px; height: 16px; }
    .testimonial-pagination nav > div:first-child { display: none; }
    .testimonial-pagination nav > div:last-child > span,
    .testimonial-pagination nav > div:last-child > a { display: flex; align-items: center; gap: 4px; }
    .testimonial-pagination a,
    .testimonial-pagination span { font-size: 12px; }
</style>

@endsection
