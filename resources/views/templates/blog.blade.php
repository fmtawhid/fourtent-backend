@extends('layouts.master') 
@section('content')
        <!-- Start Page Wrapper -->
        <main class="page-wrappper">
            <!-- Start Blog Area  -->
            <div class="axil-blog-area ax-section-gap bg-color-white">
                <div class="container">
                    <div class="row row--40">
                        <div class="col-lg-8 col-md-12 col-12">
                            @if($blogs->count())
                                @foreach($blogs as $blog)
                                    <div class="axil-blog-list wow move-up {{ !$loop->first ? 'mt--80 mt_md--30 mt_sm--30 mt_lg--50' : '' }}">
                                        <div class="blog-top">
                                            <h3 class="title"><a href="{{ route('blog-details', $blog->slug) }}">{{ $blog->title }}</a></h3>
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
                                        <div class="thumbnail">
                                            <a href="{{ route('blog-details', $blog->slug) }}">
                                                <img class="w-100" src="{{ $blog->image ? asset($blog->image) : asset('assets/images/blog/blog-list-01.jpg') }}" alt="{{ $blog->title }}">
                                            </a>
                                        </div>
                                        <div class="content">
                                            <p>{{ Str::limit(strip_tags($blog->description), 200) }}</p>
                                            <a class="axil-button btn-large btn-transparent" href="{{ route('blog-details', $blog->slug) }}"><span class="button-text">Read More</span><span class="button-icon"></span></a>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="mt--60">
                                    {{ $blogs->links() }}
                                </div>
                            @else
                                <div class="axil-blog-list wow move-up">
                                    <div class="content">
                                        <p>No blog posts matched your search for "{{ $search }}".</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-4 col-md-12 col-12 mt_md--40 mt_sm--40">
                            <!-- Start Blog Sidebar  -->
                            <div class="axil-blog-sidebar">

                                

                                <!-- Start Single Widget  -->
                                <div class="axil-single-widget category mt--80 mt_sm--30 mt_md--30 mt_lg--40">
                                    <h4 class="title mb--30">Categories</h4>
                                    <div class="inner">
                                        <ul class="category-list">
                                            @foreach ($categories as $categoryItem)
                                                <li>
                                                    <a href="{{ route('blog', ['category' => $categoryItem->id]) }}">
                                                        {{ $categoryItem->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <!-- End Single Widget  -->

                                <!-- Start Single Widget  -->
                                <div class="axil-single-widget share mt--80 mt_sm--30 mt_md--30 mt_lg--40">
                                    <div class="inner">
                                        <div class="blog-share d-flex flex-wrap">
                                            <span>Follow:</span>
                                            <ul class="social-list d-flex">
                                                <li><a href="{{ setting('facebook') }}"><i class="fab fa-facebook-f"></i></a></li>
                                                <li><a href="{{ setting('twitter') }}"><i class="fab fa-x-twitter"></i></a></li>
                                                <li><a href="{{ setting('instagram') }}"><i class="fab fa-instagram"></i></a></li>
                                                <li><a href="{{ setting('linkedin') }}"><i class="fab fa-linkedin-in"></i></a></li>
                                                <li><a href="{{ setting('instagram') }}"><i class="fab fa-instagram"></i></a></li>
                                                <li><a href="{{ setting('youtube') }}"><i class="fab fa-youtube"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Widget  -->


                                <!-- Start Single Widget  -->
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
                                                    <h6><a href="{{ route('blog-details', $recentPost->slug) }}">
                                                            {{ Str::limit($recentPost->title, 70) }}
                                                        </a></h6>
                                                    <ul class="blog-meta">
                                                        <li>{{ $recentPost->created_at ? $recentPost->created_at->format('M d, Y') : '' }}</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <!-- End Single Widget  -->

                                <!-- Start Single Widget  -->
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
                                <!-- End Single Widget  -->

                            </div>
                            <!-- End Blog Sidebar  -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Blog Area  -->

            <!-- Start Call To Action -->
            <div class="axil-call-to-action-area shape-position ax-section-gap theme-gradient">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="axil-call-to-action">
                                <div class="section-title text-center">
                                    <span class="sub-title extra04-color wow" data-splitting>Let's work together</span>
                                    <h2 class="title wow" data-splitting>Need a successful project?</h2>
                                    <a class="axil-button btn-large btn-transparent" href="#"><span
                                class="button-text">Estimate Project</span><span class="button-icon"></span></a>
                                    <div class="callto-action">
                                        <span class="text wow" data-splitting>Or call us now</span>
                                        <span class="wow" data-splitting><i class="fal fa-phone-alt"></i> <a href="#">(123)
                                    456 7890</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="shape-group">
                    <div class="shape shape-01">
                        <i class="icon icon-shape-14"></i>
                    </div>
                    <div class="shape shape-02">
                        <i class="icon icon-shape-09"></i>
                    </div>
                    <div class="shape shape-03">
                        <i class="icon icon-shape-10"></i>
                    </div>
                    <div class="shape shape-04">
                        <i class="icon icon-shape-11"></i>
                    </div>
                </div>
            </div>
            <!-- End Call To Action -->

        </main>
        <!-- End Page Wrapper -->
@endsection