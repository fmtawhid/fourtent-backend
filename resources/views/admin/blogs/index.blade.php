@extends('layouts.admin-master')

@section('content')



<!-- ================================================= -->
<!-- CONTENT -->
<!-- ================================================= -->

<section class="px-5 lg:px-4 xl:px-4 pb-8">

    <!-- ================================================= -->
    <!-- PAGE HEADING -->
    <!-- ================================================= -->

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>

            <h1 class="text-[24px] font-bold text-slate-900">
                Blogs
            </h1>

            <p class="text-[15px] text-slate-500 mt-1">
                Manage your blog posts and content.
            </p>

        </div>


        <!-- Add Blog -->

        <a
            href="{{ route('admin.blogs.create') }}"
            class="inline-flex items-center justify-center gap-2 h-10 px-5 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium transition">

            <i
                data-lucide="plus"
                class="w-4 h-4">
            </i>

            Add Blog

        </a>

    </div>


    <!-- ================================================= -->
    <!-- SUCCESS MESSAGE -->
    <!-- ================================================= -->

    @if(session('success'))

        <div
            class="mb-5 flex items-center gap-3 px-4 py-3 bg-green-50 border border-green-200 rounded-lg">

            <i
                data-lucide="circle-check"
                class="w-5 h-5 text-green-500">
            </i>

            <p class="text-[13px] text-green-700">
                {{ session('success') }}
            </p>

        </div>

    @endif


    <!-- ================================================= -->
    <!-- BLOG STAT CARDS -->
    <!-- ================================================= -->

    <div
        class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">


        <!-- Total Blogs -->

        <div
            class="bg-white border border-slate-200 rounded-lg overflow-hidden">

            <div class="p-4 flex items-start justify-between">

                <div>

                    <p class="text-[13px] text-slate-500">
                        Total Blogs
                    </p>

                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                        {{ $blogs->total() }}
                    </h2>

                </div>


                <div
                    class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                    <i
                        data-lucide="notebook-text"
                        class="w-5 h-5 text-white">
                    </i>

                </div>

            </div>


            <div class="border-t border-slate-100 px-4 py-3">

                <p class="text-[13px] text-slate-500">
                    All blog posts
                </p>

            </div>

        </div>


        <!-- Published -->

        <div
            class="bg-white border border-slate-200 rounded-lg overflow-hidden">

            <div class="p-4 flex items-start justify-between">

                <div>

                    <p class="text-[13px] text-slate-500">
                        Published
                    </p>

                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">

                        {{ \App\Models\Blog::where('status', 'published')->count() }}

                    </h2>

                </div>


                <div
                    class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                    <i
                        data-lucide="globe"
                        class="w-5 h-5 text-white">
                    </i>

                </div>

            </div>


            <div class="border-t border-slate-100 px-4 py-3">

                <p class="text-[13px] text-green-500 font-medium">
                    Live on website
                </p>

            </div>

        </div>


        <!-- Draft -->

        <div
            class="bg-white border border-slate-200 rounded-lg overflow-hidden">

            <div class="p-4 flex items-start justify-between">

                <div>

                    <p class="text-[13px] text-slate-500">
                        Drafts
                    </p>

                    <h2 class="text-[25px] font-bold text-slate-900 mt-1">

                        {{ \App\Models\Blog::where('status', 'draft')->count() }}

                    </h2>

                </div>


                <div
                    class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                    <i
                        data-lucide="file-pen-line"
                        class="w-5 h-5 text-white">
                    </i>

                </div>

            </div>


            <div class="border-t border-slate-100 px-4 py-3">

                <p class="text-[13px] text-slate-500">
                    Unpublished posts
                </p>

            </div>

        </div>


        <!-- Latest Blog -->

        <div
            class="bg-white border border-slate-200 rounded-lg overflow-hidden">

            <div class="p-4 flex items-start justify-between">

                <div class="min-w-0">

                    <p class="text-[13px] text-slate-500">
                        Latest Blog
                    </p>

                    <h2 class="text-[17px] font-bold text-slate-900 mt-2 truncate">

                        {{ $blogs->first()?->title ?? 'No blog yet' }}

                    </h2>

                </div>


                <div
                    class="w-12 h-12 flex-shrink-0 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                    <i
                        data-lucide="newspaper"
                        class="w-5 h-5 text-white">
                    </i>

                </div>

            </div>


            <div class="border-t border-slate-100 px-4 py-3">

                <p class="text-[13px] text-slate-500">

                    @if($blogs->first())
                        {{ $blogs->first()->created_at->format('d M Y') }}
                    @else
                        No posts available
                    @endif

                </p>

            </div>

        </div>

    </div>


    <!-- ================================================= -->
    <!-- BLOG TABLE -->
    <!-- ================================================= -->

    <div
        class="bg-white border border-slate-200 rounded-lg overflow-hidden">


        <!-- Table Header -->

        <div
            class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>

                <h3 class="text-[16px] font-semibold text-slate-900">
                    Blog Posts
                </h3>

                <p class="text-[13px] text-slate-500 mt-1">
                    Manage all your blog posts from here.
                </p>

            </div>


            <!-- Filter -->

            <div class="flex items-center gap-2">

                <select
                    class="h-9 px-3 bg-white border border-slate-300 rounded-lg text-[12px] text-slate-600 outline-none">

                    <option value="">
                        All Status
                    </option>

                    <option value="published">
                        Published
                    </option>

                    <option value="draft">
                        Draft
                    </option>

                </select>

            </div>

        </div>


        <!-- Table -->

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="bg-slate-50 border-b border-slate-100">

                        <th
                            class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            #
                        </th>

                        <th
                            class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            Blog
                        </th>

                        <th
                            class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            Slug
                        </th>

                        <th
                            class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            Status
                        </th>

                        <th
                            class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            Date
                        </th>

                        <th
                            class="px-5 py-3 text-right text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($blogs as $blog)

                        <tr class="hover:bg-slate-50 transition">


                            <!-- Number -->

                            <td class="px-5 py-4">

                                <span class="text-[12px] text-slate-500">
                                    {{ $blogs->firstItem() + $loop->index }}
                                </span>

                            </td>


                            <!-- Blog -->

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3 min-w-[250px]">

                                    <!-- Image -->

                                    <div
                                        class="w-14 h-12 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">

                                        @if($blog->image)

                                            <img
                                                src="{{ asset($blog->image) }}"
                                                alt="{{ $blog->title }}"
                                                class="w-full h-full object-cover">

                                        @else

                                            <div
                                                class="w-full h-full flex items-center justify-center">

                                                <i
                                                    data-lucide="image"
                                                    class="w-5 h-5 text-slate-400">
                                                </i>

                                            </div>

                                        @endif

                                    </div>


                                    <!-- Title -->

                                    <div class="min-w-0">

                                        <a
                                            href="{{ route('admin.blogs.show', $blog->id) }}"
                                            class="text-[13px] font-semibold text-slate-800 hover:text-pink-500 transition line-clamp-1">

                                            {{ $blog->title }}

                                        </a>

                                        <p
                                            class="text-[11px] text-slate-400 mt-1">

                                            Blog ID #{{ $blog->id }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            <!-- Slug -->

                            <td class="px-5 py-4">

                                <span
                                    class="text-[12px] text-slate-500 max-w-[180px] truncate block">

                                    {{ $blog->slug }}

                                </span>

                            </td>


                            <!-- Status -->

                            <td class="px-5 py-4">

                                @if($blog->status === 'published')

                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-50 text-green-600 text-[11px] font-medium">

                                        <span
                                            class="w-1.5 h-1.5 rounded-full bg-green-500">
                                        </span>

                                        Published

                                    </span>

                                @else

                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-[11px] font-medium">

                                        <span
                                            class="w-1.5 h-1.5 rounded-full bg-amber-500">
                                        </span>

                                        Draft

                                    </span>

                                @endif

                            </td>


                            <!-- Date -->

                            <td class="px-5 py-4">

                                <div>

                                    <p class="text-[12px] text-slate-700">

                                        {{ $blog->created_at->format('d M Y') }}

                                    </p>

                                    <p class="text-[10px] text-slate-400 mt-1">

                                        {{ $blog->created_at->format('h:i A') }}

                                    </p>

                                </div>

                            </td>


                            <!-- Actions -->

                            <td class="px-5 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    <!-- View -->

                                    <a
                                        href="{{ route('admin.blogs.show', $blog->id) }}"
                                        title="View"
                                        class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition">

                                        <i
                                            data-lucide="eye"
                                            class="w-3.5 h-3.5">
                                        </i>

                                    </a>


                                    <!-- Edit -->

                                    <a
                                        href="{{ route('admin.blogs.edit', $blog->id) }}"
                                        title="Edit"
                                        class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-blue-50 hover:text-blue-500 transition">

                                        <i
                                            data-lucide="pencil"
                                            class="w-3.5 h-3.5">
                                        </i>

                                    </a>


                                    <!-- Delete -->

                                    <form
                                        action="{{ route('admin.blogs.destroy', $blog->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this blog?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Delete"
                                            class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-red-50 hover:text-red-500 transition">

                                            <i
                                                data-lucide="trash-2"
                                                class="w-3.5 h-3.5">
                                            </i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>


                    @empty

                        <!-- Empty State -->

                        <tr>

                            <td
                                colspan="6"
                                class="px-5 py-16 text-center">

                                <div
                                    class="flex flex-col items-center justify-center">

                                    <div
                                        class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-4">

                                        <i
                                            data-lucide="notebook-text"
                                            class="w-6 h-6 text-slate-400">
                                        </i>

                                    </div>

                                    <h3
                                        class="text-[14px] font-semibold text-slate-800">

                                        No blogs found

                                    </h3>

                                    <p
                                        class="text-[12px] text-slate-400 mt-1 mb-4">

                                        Start creating your first blog post.

                                    </p>

                                    <a
                                        href="{{ route('admin.blogs.create') }}"
                                        class="inline-flex items-center gap-2 px-4 h-9 bg-[#303035] text-white rounded-lg text-[11px] font-medium hover:bg-[#222226]">

                                        <i
                                            data-lucide="plus"
                                            class="w-3.5 h-3.5">
                                        </i>

                                        Create Blog

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- ================================================= -->
        <!-- PAGINATION -->
        <!-- ================================================= -->

        @if($blogs->hasPages())

            <div
                class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">

                <p class="text-[12px] text-slate-500">

                    Showing

                    <span class="font-medium text-slate-700">
                        {{ $blogs->firstItem() }}
                    </span>

                    to

                    <span class="font-medium text-slate-700">
                        {{ $blogs->lastItem() }}
                    </span>

                    of

                    <span class="font-medium text-slate-700">
                        {{ $blogs->total() }}
                    </span>

                    blogs

                </p>


                <div class="blog-pagination">

                    {{ $blogs->links() }}

                </div>

            </div>

        @endif

    </div>

</section>




    <!-- ================================================= -->
    <!-- PAGINATION STYLE -->
    <!-- ================================================= -->

    <style>

        .blog-pagination nav {
            display: flex;
            align-items: center;
        }

        .blog-pagination svg {
            width: 16px;
            height: 16px;
        }

        .blog-pagination nav > div:first-child {
            display: none;
        }

        .blog-pagination nav > div:last-child > span,
        .blog-pagination nav > div:last-child > a {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .blog-pagination a,
        .blog-pagination span {
            font-size: 12px;
        }

    </style>

@endsection