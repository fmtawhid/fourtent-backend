@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Contact Messages</h1>
            <p class="text-[15px] text-slate-500 mt-1">Manage all incoming contact form submissions.</p>
        </div>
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
                <h3 class="text-[16px] font-semibold text-slate-900">Message List</h3>
                <p class="text-[13px] text-slate-500 mt-1">New inquiries from website visitors.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">#</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Name</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Email</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">Date</th>
                        <th class="px-5 py-3 text-right text-[11px] font-semibold uppercase tracking-wide text-slate-500">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($messages as $message)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $messages->firstItem() + $loop->index }}</span></td>
                            <td class="px-5 py-4"><span class="text-[13px] font-semibold text-slate-800">{{ $message->name }}</span></td>
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-600">{{ $message->email }}</span></td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-[10px] font-medium
                                    @if($message->status === 'new') bg-yellow-100 text-yellow-700
                                    @elseif($message->status === 'read') bg-blue-100 text-blue-700
                                    @else bg-green-100 text-green-700 @endif">
                                    {{ ucfirst($message->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4"><span class="text-[12px] text-slate-500">{{ $message->created_at->format('d M Y') }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.contact-messages.show', $message->id) }}" title="View" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-blue-50 hover:text-blue-500 transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </a>

                                    <form action="{{ route('admin.contact-messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?')">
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
                                        <i data-lucide="mail" class="w-6 h-6 text-slate-400"></i>
                                    </div>
                                    <h3 class="text-[14px] font-semibold text-slate-800">No messages found</h3>
                                    <p class="text-[12px] text-slate-400 mt-1">Visitors have not sent any messages yet.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-[12px] text-slate-500">
                    Showing
                    <span class="font-medium text-slate-700">{{ $messages->firstItem() }}</span>
                    to
                    <span class="font-medium text-slate-700">{{ $messages->lastItem() }}</span>
                    of
                    <span class="font-medium text-slate-700">{{ $messages->total() }}</span>
                    messages
                </p>
                <div class="contact-pagination">{{ $messages->links() }}</div>
            </div>
        @endif
    </div>
</section>

<style>
    .contact-pagination nav { display: flex; align-items: center; }
    .contact-pagination svg { width: 16px; height: 16px; }
    .contact-pagination nav > div:first-child { display: none; }
    .contact-pagination nav > div:last-child > span,
    .contact-pagination nav > div:last-child > a { display: flex; align-items: center; gap: 4px; }
    .contact-pagination a,
    .contact-pagination span { font-size: 12px; }
</style>

@endsection
