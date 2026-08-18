@extends('layouts.master')

@section('content')
    <main class="page-wrapper">
        <div class="axil-blog-area ax-section-gap bg-color-white">
            <div class="container">
                <div class="row row--40">
                    <div class="col-lg-8 col-md-12 col-12">
                        <div class="axil-blog-details-area">
                            <div class="wrapper">
                                <div class="blog-top">
                                    <h3 class="title">{{ $blog->title }}</h3>
                                    <div class="author">
                                        <div class="author-thumb">
                                            <img src="{{ asset('assets/images/blog/author-01.jpg') }}" alt="{{ $blog->title }}">
                                        </div>
                                        <div class="info">
                                            <h6>Admin</h6>
                                            <ul class="blog-meta">
                                                <li>{{ $blog->created_at ? $blog->created_at->format('M d, Y') : '' }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                @if($blog->image)
                                    <div class="thumbnail mb--60 mb_sm--20 mb_md--20">
                                        <img class="w-100" src="{{ asset($blog->image) }}" alt="{{ $blog->title }}">
                                    </div>
                                @endif

                                <div class="content mb--40 mb_sm--20 mb_md--20">
                                    {!! $blog->description !!}
                                </div>

                                <div class="blog-share d-flex flex-wrap align-items-center mb--80 mb_sm--30 mb">
                                    <span class="text">Share on:</span>
                                    <ul class="social-share d-flex">
                                        <li>
                                            <a href="javascript:void(0)" onclick="shareOnSocial('facebook', '{{ addslashes($blog->title) }}', '{{ url()->current() }}'); return false;">
                                                <i class="fab fa-facebook-f"></i>Facebook
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" onclick="shareOnSocial('twitter', '{{ addslashes($blog->title) }}', '{{ url()->current() }}'); return false;">
                                                <i class="fab fa-x-twitter"></i>twitter
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" onclick="shareOnSocial('linkedin', '{{ addslashes($blog->title) }}', '{{ url()->current() }}'); return false;">
                                                <i class="fab fa-linkedin-in"></i>Linkedin
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-12 col-12 mt_md--40 mt_sm--40">
                        <div class="axil-blog-sidebar">
                            <div class="axil-single-widget search">
                                <h4 class="title mb--30">Search</h4>
                                <div class="inner">
                                    <form action="{{ route('blog') }}" method="GET" class="blog-search">
                                        <input type="text" name="search" placeholder="Search…" value="{{ request('search') }}">
                                        <button type="submit" class="search-button"><i class="fal fa-search"></i></button>
                                    </form>
                                </div>
                            </div>

                            <div class="axil-single-widget category mt--80 mt_sm--30 mt_md--30 mt_lg--40">
                                <h4 class="title mb--30">Categories</h4>
                                <div class="inner">
                                    <ul class="category-list">
                                        @foreach ($categories as $categoryItem)
                                            <li>
                                                <a href="{{ route('blog', ['category' => $categoryItem->id]) }}">{{ $categoryItem->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <div class="axil-single-widget share mt--80 mt_sm--30 mt_md--30 mt_lg--40">
                                <div class="inner">
                                    <div class="blog-share d-flex flex-wrap">
                                        <span>Follow:</span>
                                        <ul class="social-list d-flex">
                                            <li><a href="{{ setting('facebook') ?? '#' }}"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="{{ setting('twitter') ?? '#' }}"><i class="fab fa-x-twitter"></i></a></li>
                                            <li><a href="{{ setting('instagram') ?? '#' }}"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="{{ setting('linkedin') ?? '#' }}"><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href="{{ setting('youtube') ?? '#' }}"><i class="fab fa-youtube"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="axil-single-widget small-post-wrapper mt--80 mt_sm--30 mt_md--30 mt_lg--40">
                                <h4 class="title mb--30">Recent post</h4>
                                <div class="inner">
                                    @foreach($recentPosts as $recentPost)
                                        <div class="small-post">
                                            <div class="thumbnail">
                                                <a href="{{ route('blog-details', $recentPost->slug) }}">
                                                    <img src="{{ $recentPost->image ? asset($recentPost->image) : asset('assets/images/blog/blog-sm-01.jpg') }}" alt="{{ $recentPost->title }}">
                                                </a>
                                            </div>
                                            <div class="content">
                                                <h6><a href="{{ route('blog-details', $recentPost->slug) }}">{{ Str::limit($recentPost->title, 70) }}</a></h6>
                                                <ul class="blog-meta">
                                                    <li>{{ $recentPost->created_at ? $recentPost->created_at->format('M d, Y') : '' }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="axil-single-widget tags mt--80 mt_sm--30 mt_md--30 mt_lg--40">
                                <h4 class="title mb--30">Tags</h4>
                                <div class="inner">
                                    <ul class="tags-list">
                                        @foreach ($sidebarTags as $tag)
                                            <li><a href="{{ route('blog', ['search' => $tag]) }}">{{ $tag }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function shareOnSocial(platform, title, url) {
            const encodedUrl = encodeURIComponent(url);
            const encodedTitle = encodeURIComponent(title || '');
            let shareLink = '';

            switch (platform) {
                case 'facebook':
                    shareLink = 'https://www.facebook.com/sharer/sharer.php?u=' + encodedUrl;
                    break;
                case 'twitter':
                    shareLink = 'https://twitter.com/intent/tweet?text=' + encodedTitle + '&url=' + encodedUrl;
                    break;
                case 'linkedin':
                    shareLink = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodedUrl;
                    break;
                default:
                    return;
            }

            window.open(shareLink, '_blank', 'width=600,height=500');
        }
    </script>
@endsection
