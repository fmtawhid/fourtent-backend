@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Contact Message</h1>
            <p class="text-[15px] text-slate-500 mt-1">Read and manage the submitted inquiry.</p>
        </div>

        <a href="{{ route('admin.contact-messages.index') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 border border-slate-300 text-slate-700 rounded-lg text-[12px] font-medium bg-white hover:bg-slate-50">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Messages
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6">
        @if(session('success'))
            <div class="mb-5 flex items-center gap-3 px-4 py-3 bg-green-50 border border-green-200 rounded-lg">
                <i data-lucide="circle-check" class="w-5 h-5 text-green-500"></i>
                <p class="text-[13px] text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
            <div>
                <p class="text-[11px] uppercase tracking-wide text-slate-500 mb-1">Name</p>
                <p class="text-[14px] font-semibold text-slate-800">{{ $contactMessage->name }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wide text-slate-500 mb-1">Email</p>
                <p class="text-[14px] font-semibold text-slate-800">{{ $contactMessage->email }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wide text-slate-500 mb-1">Phone</p>
                <p class="text-[14px] font-semibold text-slate-800">{{ $contactMessage->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wide text-slate-500 mb-1">Status</p>
                <span class="inline-flex items-center rounded-full px-2 py-1 text-[10px] font-medium
                    @if($contactMessage->status === 'new') bg-yellow-100 text-yellow-700
                    @elseif($contactMessage->status === 'read') bg-blue-100 text-blue-700
                    @else bg-green-100 text-green-700 @endif">
                    {{ ucfirst($contactMessage->status) }}
                </span>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <p class="text-[11px] uppercase tracking-wide text-slate-500 mb-2">Message</p>
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 text-[13px] leading-7 text-slate-700 whitespace-pre-line">
                {{ $contactMessage->message }}
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3 pt-4 border-t border-slate-100">
            <form action="{{ route('admin.contact-messages.status', $contactMessage->id) }}" method="POST" class="inline-block">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="read">
                <button type="submit" class="inline-flex items-center justify-center h-10 px-4 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium">
                    Mark as Read
                </button>
            </form>

            <form action="{{ route('admin.contact-messages.status', $contactMessage->id) }}" method="POST" class="inline-block">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="replied">
                <button type="submit" class="inline-flex items-center justify-center h-10 px-4 border border-slate-300 rounded-lg text-[12px] font-medium text-slate-700 hover:bg-slate-50">
                    Mark as Replied
                </button>
            </form>

            <form action="{{ route('admin.contact-messages.destroy', $contactMessage->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?')" class="inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center h-10 px-4 border border-red-200 rounded-lg text-[12px] font-medium text-red-600 hover:bg-red-50">
                    Delete
                </button>
            </form>
        </div>
    </div>
</section>

@endsection
