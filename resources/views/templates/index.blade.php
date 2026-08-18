@extends('layouts.master')
@section('content')
        <!-- Start Page Wrapper -->
        <main class="page-wrapper">
            <!-- Start Slider Area -->
            <div class="axil-slider-area axil-slide-activation">
                <!-- Start Single Slide -->
                <div class="axil-slide banner-technology bg_image bg_image--1 theme-gradient">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-12 col-12">
                                <div class="content text-center">
                                    <h1 class="axil-display-1 mb--60 mb_sm--30 mb_md--30 wow slideFadeInUp" data-wow-duration="1s" data-wow-delay="500ms">Video editing, digital marketing & data analytics</h1>
                                    <a class="axil-button btn-large btn-transparent wow slideFadeInUp" data-wow-duration="1s" data-wow-delay="800ms" href="{{ route('portfolio') }}"><span
                                            class="button-text">See Our Work</span><span class="button-icon"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Single Slide -->
            </div>
            <!-- End Slider Area -->

            <!-- Start Client Logo Area  -->
            <div class="axil-client-area bg-shape-image-position bg-color-white axil-bg-oval">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title mb--60 text-center">
                                <h5>Brands we help grow</h5>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="client-logo">
                                <ul class="client-list axil-carousel liststyle d-flex justify-content-center text-center justify-content-md-between" data-slick-options='{
                                    "spaceBetween": 0, 
                                    "slidesToShow": 6, 
                                    "slidesToScroll": 1, 
                                    "arrows": false, 
                                    "infinite": true,
                                    "centerMode":true,
                                    "dots": false
                                }' data-slick-responsive='[
                                    {"breakpoint":769, "settings": {"slidesToShow": 4}},
                                    {"breakpoint":756, "settings": {"slidesToShow": 4}},
                                    {"breakpoint":660, "settings": {"slidesToShow": 4}},
                                    {"breakpoint":600, "settings": {"slidesToShow": 3}},
                                    {"breakpoint":481, "settings": {"slidesToShow": 2}}
                                ]'>
                                    @foreach ($brands as $brand)
                                    <li><a href="#">
                                            <img src="{{ $brand->image }}" alt="Client Images">
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-shape-image">
                    <img class="light-image" src="assets/images/others/background-shape.svg" alt="Bg images">
                    <img class="dark-image" src="assets/images/others/background-shape-dark.svg" alt="Bg images">
                </div>
            </div>
            <!-- End Client Logo Area  -->

            <!-- Start Service Area -->
            <div class="axil-service-area ax-section-gap bg-color-white">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-xl-6">
                            <div class="section-title text-start mb--120 mb_md--5 mb_sm--5">
                                <span class="sub-title extra08-color wow" data-splitting>what we can do for you</span>
                                <h2 class="title wow" data-splitting><span>Services we can help <br /> you with</span>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($services->take(6) as $service)
                            @php
                                $serviceIconFile = 'assets/images/icons/icon-' . (($loop->index % 6) + 1) . '.svg';
                                $serviceTone = match ($loop->index % 3) {
                                    1 => 'gradient-color-02 space-to-top',
                                    2 => 'gradient-color-03 space-to-top2',
                                    default => 'gradient-color-04',
                                };
                            @endphp

                            <!-- Start Single Service -->
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12 move-up wow">
                                <div class="axil-service text-center axil-control paralax-image service-bg-gray {{ $loop->index % 3 === 0 ? '' : ($loop->index % 3 === 1 ? 'space-to-top' : 'space-to-top2') }}">
                                    <div class="inner">
                                        <div class="icon {{ $serviceTone }}">
                                            <div class="icon-inner">
                                                <img src="assets/images/icons/layer.svg" alt="Icon Images">
                                                <div class="image-2 text-white" style="font-size: 25px;">
                                                    @if(str_contains($service->icon, 'fa-'))
                                                        <i class="{{ $service->icon }}" aria-hidden="true"></i>
                                                    @else
                                                        <img src="{{ asset($serviceIconFile) }}" alt="{{ $service->name }}">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <h4 class="title wow"><a href="{{ route('service-details', $service->slug) }}">{{ $service->name }}</a></h4>
                                            <p class="wow">{{ $service->short_description }}</p>
                                            <a class="axil-button" data-hover="Learn More" href="{{ route('service-details', $service->slug) }}">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Service -->
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- End Service Area -->

            <!-- Start Portfolio Area -->
            <div class="axil-portfolio-area ax-section-gap bg-color-lightest">
                <div class="container axil-masonary-wrapper">
                    <div class="row align-items-end">
                        <div class="col-lg-5 col-md-12">
                            <div class="section-title mb_md--20 mb_sm--20">
                                <span class="sub-title extra07-color wow" data-splitting>our projects</span>
                                <h2 class="title wow mb--0" data-splitting>Some of our finest work.</h2>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-12">
                            <div class="messonry-button text-start text-lg-end">
                                <button data-filter="*" class="is-checked"><span class="filter-text">All</span></button>
                                @foreach ($portfolios_types->take(3) as $type)
                                    <button data-filter=".type-{{ $type->id }}"><span class="filter-text">{{ $type->name }}</span></button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mesonry-list grid-metro3 mt--20">
                                @forelse ($portfolios->take(6) as $portfolio)
                                    <!-- Start Single Portfolio -->
                                    <div class="portfolio portfolio_style--1 axil-control portfolio-33-33 type-{{ $portfolio->type_id }} {{ $loop->first ? 'active' : '' }}">
                                        <div class="inner move-up wow">
                                            <div class="thumb paralax-image">
                                                <a href="#"><img src="{{ asset($portfolio->image) }}" alt="{{ $portfolio->name }}"></a>
                                            </div>
                                            <div class="port-overlay-info">
                                                <div class="hover-action">
                                                    <h4 class="title"><a href="#">{{ $portfolio->name }}</a></h4>
                                                    <span class="category">{{ $portfolio->type?->name ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Portfolio -->
                                @empty
                                    <div class="col-lg-12">
                                        <p class="text-center">No portfolio items yet.</p>
                                    </div>
                                @endforelse
                            </div>
                            <div class="view-all-portfolio-button mt--60 text-center move-up wow">
                                <a class="axil-button btn-extra-large btn-transparent" href="{{ route('portfolio') }}"><span
                                        class="button-text">Discover
                                        More Projects</span><span class="button-icon"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Portfolio Area -->

            <!-- Start Counterup Area -->
            <div class="axil-counterup-area ax-section-gap bg-color-white">
                <div class="container">
                    <div class="row align-items-center">
                        <!-- Start Section Title -->
                        <div class="col-lg-5 col-12">
                            <div class="section-title text-start">
                                <span class="sub-title extra08-color wow" data-splitting>experts in field</span>
                                <h2 class="title wow" data-splitting>What makes Fourtent special?</h2>
                                <p class="subtitle-2 wow pr--0" data-splitting>We blend creative storytelling, performance marketing, and real-time insights to help businesses grow with clarity and confidence.</p>
                                <div class="view-all-portfolio-button mt--40">
                                    <a class="axil-button btn-large btn-transparent" href="#"><span
                                            class="button-text">Book a Call</span><span class="button-icon"></span></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Section Title -->

                        <!-- Start Counterup Area -->
                        <div class="col-lg-6 offset-xl-1 col-12 mt_md--40 mt_sm--40">
                            <div class="row">
                                <!-- Start Single Counterup  -->
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="axil-counterup text-center counter-1 move-up wow">
                                        <div class="icon">
                                            <img src="{{ asset('assets/images/counterup/shape-01.png') }}" alt="Shape Images">
                                        </div>
                                        <h3 class="count">{{ $indexData->counter1 ?? '20' }}</h3>
                                        <p>Years of growth</p>
                                    </div>
                                </div>
                                <!-- End Single Counterup  -->

                                <!-- Start Single Counterup  -->
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="axil-counterup text-center color-style-two mt--60 mt_mobile--40 move-up wow">
                                        <div class="icon">
                                            <img src="{{ asset('assets/images/counterup/shape-02.png') }}" alt="Shape Images">
                                        </div>
                                        <h3 class="count">{{ $indexData->counter2 ?? '250' }}</h3>
                                        <p>Projects delivered</p>
                                    </div>
                                </div>
                                <!-- End Single Counterup  -->

                                <!-- Start Single Counterup  -->
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="axil-counterup text-center color-style-three mt_mobile--40 move-up wow">
                                        <div class="icon">
                                            <img src="{{ asset('assets/images/counterup/shape-03.png') }}" alt="Shape Images">
                                        </div>
                                        <h3 class="count">{{ $indexData->counter3 ?? '80' }}</h3>
                                        <p>Campaigns launched</p>
                                    </div>
                                </div>
                                <!-- End Single Counterup  -->

                                <!-- Start Single Counterup  -->
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="axil-counterup text-center color-style-four mt--60 mt_mobile--40 move-up wow">
                                        <div class="icon">
                                            <img src="{{ asset('assets/images/counterup/shape-04.png') }}" alt="Shape Images">
                                        </div>
                                        <h3 class="count">{{ $indexData->counter4 ?? '95' }}</h3>
                                        <p>Client retention</p>
                                    </div>
                                </div>
                                <!-- End Single Counterup  -->
                            </div>
                        </div>
                        <!-- End Counterup Area -->

                    </div>
                </div>
            </div>
            <!-- End Counterup Area -->

            <!-- Start Testimonial Area -->
            <div class="axil-testimonial-area ax-section-gap bg-color-lightest">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title text-center">
                                <span class="sub-title extra05-color wow" data-splitting>testimonials</span>
                                <h2 class="title wow" data-splitting>What our clients say</h2>
                                <p class="subtitle-2 wow" data-splitting>Fourtent helps brands move faster with better creative, stronger campaigns, and smarter decisions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-activation">
                        <div class="row axil-testimonial-single">
                            @forelse ($testimonials->take(2) as $testimonial)
                                <!-- Start Single Testimonial -->
                                <div class="col-lg-6 mt--60">
                                    <div class="axil-testimonial {{ $loop->first ? 'active' : '' }} move-up wow">
                                        <div class="inner">
                                            <div class="clint-info-wrapper">
                                                <div class="thumb">
                                                    @if($testimonial->image)
                                                        <img src="{{ asset($testimonial->image) }}" alt="{{ $testimonial->name }}">
                                                    @else
                                                        <img src="{{ asset('assets/images/testimonial/client-01.png') }}" alt="{{ $testimonial->name }}">
                                                    @endif
                                                </div>
                                                <div class="client-info">
                                                    <h4 class="title">{{ $testimonial->name }}</h4>
                                                    <span>{{ $testimonial->title }}</span>
                                                </div>
                                            </div>
                                            <div class="description">
                                                <p class="subtitle-3">{{ $testimonial->note }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Testimonial -->
                            @empty
                                <div class="col-lg-12">
                                    <p class="text-center">No testimonials available.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Testimonial Area -->


            <!-- Start Blog Area -->
            <div class="axil-blog-area ax-section-gap bg-color-lightest">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title text-center">
                                <span class="sub-title extra04-color">what's going on</span>
                                <h2 class="title">Latest insights</h2>
                                <p class="subtitle-2">Fresh ideas on video strategy, digital growth, and smarter data-driven marketing.</p>
                            </div>
                        </div>
                    </div>
                    <div class="row blog-list-wrapper mt--20">
                        @foreach($blogs->take(2) as $blog)
                        <!-- Start Blog Area -->
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="axil-blog axil-control mt--40 active move-up wow">
                                <div class="content">
                                    <div class="content-wrap paralax-image">
                                        <div class="inner">
                                            <!-- <span class="category">DEMO</span> -->
                                            <h5 class="title"><a href="{{ route('blog-details', $blog->slug) }}">{{ Str::limit($blog->title, 40) }}</a></h5>
                                            <p class="subtitle-3">{{ Str::limit(strip_tags($blog->description), 100) }}</p>

                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="thumbnail">
                                    <div class="image">
                                        <img src="{{ $blog->image }}" alt="Blog images">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Blog Area -->
                         @endforeach
                        
                    </div>
                </div>
            </div>
            <!-- End Blog Area -->

            <!-- Start Call To Action -->
            <div class="axil-call-to-action-area shape-position ax-section-gap theme-gradient">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="axil-call-to-action">
                                <div class="section-title text-center">
                                    <span class="sub-title extra04-color wow" data-splitting>Let's work together</span>
                                    <h2 class="title wow" data-splitting>Need a growth partner for your next campaign?</h2>
                                    <a class="axil-button btn-large btn-transparent" href="{{ route('contact') }}"><span
                                class="button-text">Estimate Project</span><span class="button-icon"></span></a>
                                    <div class="callto-action">
                                        <span class="text wow" data-splitting>Or call us now</span>
                                        <span class="wow" data-splitting><i class="fal fa-phone-alt"></i> <a href="tel:{{ setting('phone') }}"> {{ setting('phone') }}</a></span>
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


       