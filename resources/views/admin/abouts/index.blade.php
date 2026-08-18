@extends('layouts.admin-master')

@section('content')
<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">About Pages</h1>
            <p class="text-[15px] text-slate-500 mt-1">Manage about page content, counters, and value cards.</p>
        </div>
        <a href="{{ route('admin.abouts.create') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add About Page
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 px-4 py-3 bg-green-50 border border-green-200 rounded-lg">
            <i data-lucide="circle-check" class="w-5 h-5 text-green-500"></i>
            <p class="text-[13px] text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-[12px] font-semibold text-slate-700">Title</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-slate-700">Status</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-slate-700">Created</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-slate-700 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($abouts as $about)
                        <tr>
                            <td class="px-4 py-3 text-[13px] text-slate-700">{{ $about->title ?? 'About Page' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-[11px] font-medium {{ $about->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($about->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-[13px] text-slate-500">{{ $about->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.abouts.edit', $about) }}" class="inline-flex items-center justify-center w-8 h-8 border border-slate-200 rounded-md text-slate-700 hover:bg-slate-50"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                                    <form action="{{ route('admin.abouts.destroy', $about) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 border border-red-200 rounded-md text-red-600 hover:bg-red-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-[13px] text-slate-500">No about pages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($abouts->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $abouts->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
