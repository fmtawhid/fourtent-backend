@extends('layouts.master')
@section('content')
    @php
        $aboutData = $about ?? null;
    @endphp

    @if($aboutData)
        <main class="page-wrapper">
            <div class="axil-breadcrumb-area breadcrumb-style-2 single-service pt--170 pb--70 theme-gradient">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 order-2 order-lg-1 mt_md--30 mt_sm--30">
                            <div class="inner">
                                <h1 class="title">{{ $aboutData->title ?: 'One of the fastest growing agency' }}</h1>
                                <p>{{ $aboutData->description ?: 'We design and develop web and mobile applications for our clients worldwide.' }}</p>
                            </div>
                        </div>
                        <div class="col-lg-6 order-1 order-lg-2">
                            <div class="thumbnail text-start text-lg-end">
                                <div class="image-group text-end">
                                    <img class="image-1 paralax-image" src="{{ asset('assets/images/slider/white-shape.png') }}" alt="Slider images">
                                    <img class="image-2 paralax-image" src="{{ $aboutData->image ? asset($aboutData->image) : asset('assets/images/slider/banner-about.svg') }}" alt="{{ $aboutData->title ?: 'About image' }}">
                                </div>
                                <div class="shape-group">
                                    <div class="shape shape-1"><i class="icon icon-breadcrumb-1"></i></div>
                                    <div class="shape shape-2"><i class="icon icon-breadcrumb-2"></i></div>
                                    <div class="shape shape-3 customOne"><i class="icon icon-breadcrumb-3"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="axil-featured-area ax-section-gap bg-color-white">
                <div class="container">
                    <div class="row d-flex flex-wrap axil-featured row--40">
                        <div class="col-lg-6 col-xl-6 col-md-12 col-12">
                            <div class="thumb-inner">
                                <div class="thumbnail">
                                    <img class="image w-100" src="{{ $aboutData->image_one ? asset($aboutData->image_one) : asset('assets/images/featured/featured-image-02.jpg') }}" alt="{{ $aboutData->title1 ?: 'Featured Images' }}">
                                </div>
                                <div class="shape-group">
                                    <div class="shape"><i class="icon icon-breadcrumb-2"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-xl-6 col-md-12 col-12 mt_md--40 mt_sm--40">
                            <div class="inner">
                                <div class="section-title text-start">
                                    <span class="sub-title extra04-color wow">{{ $aboutData->subtitle1 ?: 'featured case study' }}</span>
                                    <h2 class="title wow"><a href="#">{{ $aboutData->title1 ?: 'Building software for world changers' }}</a></h2>
                                    <p class="subtitle-2 wow">{{ $aboutData->description1 ?: 'Donec metus lorem, vulputate at sapien sit amet, auctor iaculis lorem. In vel hendrerit nisi. Vestibulum eget risus velit. Aliquam tristique libero at dui sodales, et placerat orci lobortis.' }}</p>
                                    <a class="axil-button btn-large btn-transparent" href="{{ route('blog') }}"><span class="button-text">Read Article</span><span class="button-icon"></span></a>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="axil-counterup-area ax-section-gap bg-color-white">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-5 col-12">
                            <div class="section-title text-start">
                                <span class="sub-title extra08-color wow" data-splitting>{{ $aboutData->subtitle2 ?: 'experts in field' }}</span>
                                <h2 class="title wow" data-splitting>{{ $aboutData->title2 ?: 'What makes Fourtent special?' }}</h2>
                                <p class="subtitle-2 wow pr--0" data-splitting>{{ $aboutData->description2 ?: 'We blend creative storytelling, performance marketing, and real-time insights to help businesses grow with clarity and confidence.' }}</p>
                                <div class="view-all-portfolio-button mt--40">
                                    <a class="axil-button btn-large btn-transparent" href="{{ route('contact') }}"><span class="button-text">Book a Call</span><span class="button-icon"></span></a>
                                </div>
                            </div>
                        </div>

                        <!-- Start Counterup Area -->
                        <div class="col-lg-6 offset-xl-1 col-12 mt_md--40 mt_sm--40">
                            <div class="row">
                                <!-- Start Single Counterup  -->
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="axil-counterup text-center counter-1 move-up wow">
                                        <div class="icon">
                                            <img src="assets/images/counterup/shape-01.png" alt="Shape Images">
                                        </div>
                                        <h3 class="count">{{ $about->counter1 ?? '4' }}</h3>
                                        <p>Years of growth</p>
                                    </div>
                                </div>
                                <!-- End Single Counterup  -->

                                <!-- Start Single Counterup  -->
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="axil-counterup text-center color-style-two mt--60 mt_mobile--40 move-up wow">
                                        <div class="icon">
                                            <img src="assets/images/counterup/shape-02.png" alt="Shape Images">
                                        </div>
                                        <h3 class="count">{{ $about->counter2 ?? '250' }}</h3>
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
                                        <h3 class="count">{{ $about->counter3 ?? '80' }}</h3>
                                        <p>Campaigns launched</p>
                                    </div>
                                </div>
                                <!-- End Single Counterup  -->

                                <!-- Start Single Counterup  -->
                                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                    <div class="axil-counterup text-center color-style-four mt--60 mt_mobile--40 move-up wow">
                                        <div class="icon">
                                            <img src="assets/images/counterup/shape-04.png" alt="Shape Images">
                                        </div>
                                        <h3 class="count">{{ $about->counter4 ?? '96' }}</h3>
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

            <div class="axil-service-area ax-section-gap bg-color-lightest">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title text-center">
                                <span class="sub-title extra08-color wow" data-splitting>our values</span>
                                <h2 class="title wow" data-splitting>Why should you work with us?</h2>
                                <p class="subtitle-2 wow" data-splitting>{{ $aboutData->description2 ?: 'Nulla facilisi. Nullam in magna id dolor blandit rutrum eget vulputate augue sed eu leo eget risus imperdiet.' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach($aboutData->values as $index => $value)
                            <div class="col-lg-4 col-md-6 col-12 mt--90 mt_md--40 mt_sm--30">
                                <div class="axil-service-style--3 {{ ['','color-var--2','color-var--3','color-var--4','color-var--5'][$index % 6] }} move-up wow">
                                    <div class="icon">
                                        <img src="{{ asset('assets/images/icons/layer.svg') }}" alt="Icon Images">
                                        <div class="text">{{ $index + 1 }}</div>
                                    </div>
                                    <div class="content">
                                        <h4 class="title"><a href="#">{{ $value->title ?: 'Value Title' }}</a></h4>
                                        <p>{{ $value->description ?: 'Value description goes here.' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>
    @else
        <main class="page-wrapper">
            <div class="axil-breadcrumb-area breadcrumb-style-2 single-service pt--170 pb--70 theme-gradient">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12 text-center">
                            <div class="inner">
                                <h1 class="title">About page not found</h1>
                                <p>Please add content from the admin About page section.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    @endif
@endsection