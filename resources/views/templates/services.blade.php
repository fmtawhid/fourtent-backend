@extends('layouts.master') 
@section('content')
        <!-- Start Page Wrapper -->
        <main class="page-wrappper">

            <!-- Start Breadcrumb Area -->
            <div class="axil-breadcrumb-area breadcrumb-style-2 pt--170 pb--70 theme-gradient">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-5 order-2 order-lg-1 mt_md--30 mt_sm--30">
                            <div class="inner">
                                <div class="content">
                                    <h1 class="page-title mb--20">Best solutions for your business</h1>
                                    <p class="subtitle-2">A quick view of industry specific problems solved with design
                                        by the awesome team at Keystroke.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 order-1 order-lg-2">
                            <div class="breadcrumb-thumbnail-group with-image-group text-start text-lg-end">
                                <div class="thumbnail">
                                    <img class="paralax-image" src="assets/images/others/keystoke-image-1.png" alt="Keystoke Images">
                                </div>
                                <div class="image-group">
                                    <img class="paralax-image" src="assets/images/others/keystoke-image-2.svg" alt="Keystoke Images">
                                </div>

                                <div class="shape-group">
                                    <div class="shape shape-1">
                                        <i class="icon icon-breadcrumb-1"></i>
                                    </div>
                                    <div class="shape shape-2">
                                        <i class="icon icon-breadcrumb-2"></i>
                                    </div>
                                    <div class="shape shape-3 customOne">
                                        <i class="icon icon-breadcrumb-3"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Breadcrumb Area -->


            <!-- Axil Scroll Navigation Area  -->
            <div class="axil-scroll-navigation-area axil-scroll-navigation position-relative bg-color-white">
                

                <!-- Start Navigation Content  -->
                <div id="section1" class="section axil-service-area bg-color-white ax-section-gap">
                    <div class="container">
                        
                        <!-- Start Service Wrapper  -->
                        <div class="row">


                            @foreach ($services as $service)
                            
                            <!-- Start Single Service  -->
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="axil-service text-start axil-control paralax-image active">
                                    <div class="inner">
                                        <div class="icon">
                                            <div class="icon-inner">
                                                <img src="assets/images/icons/layer.svg" alt="Icon Images">
                                                <div class="image-2 text-white" style="font-size: 25px;">
                                                    @if(str_contains($service->icon, 'fa-'))
                                                        <i class="{{ $service->icon }}"></i>
                                                    @else
                                                        {{ $service->icon }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <h4 class="title"><a href="{{ route('service-details', $service->slug) }}">{{ $service->name }}</a></h4>
                                            <p>{{ $service->short_description }}</p>
                                            <a class="axil-button" data-hover="Learn More" href="{{ route('service-details', $service->slug) }}">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Service  -->
                            @endforeach









                            <!-- Start Single Service  -->
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="axil-service text-start axil-control paralax-image">
                                    <div class="inner">
                                        <div class="icon gradient-color-02">
                                            <div class="icon-inner">
                                                <img src="assets/images/icons/layer.svg" alt="Icon Images">
                                                <div class="image-2"><i class="fas fa-mobile-alt"></i></div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <h4 class="title"><a href="single-service.html">Website design</a></h4>
                                            <p>We design professional looking yet simple websites. Our designs are
                                                search engine
                                                and user friendly. </p>
                                            <a class="axil-button" data-hover="Learn More" href="single-service.html">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Service  -->

                            <!-- Start Single Service  -->
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="axil-service text-start axil-control paralax-image">
                                    <div class="inner">
                                        <div class="icon gradient-color-03">
                                            <div class="icon-inner">
                                                <img src="assets/images/icons/layer.svg" alt="Icon Images">
                                                <div class="image-2"><img src="assets/images/icons/icon-01.svg" alt="Shape Images"></div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <h4 class="title"><a href="single-service.html">Mobile app design</a></h4>
                                            <p>We design professional looking yet simple websites. Our designs are
                                                search engine
                                                and user friendly. </p>
                                            <a class="axil-button" data-hover="Learn More" href="single-service.html">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Service  -->

                            <!-- Start Single Service  -->
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="axil-service text-start axil-control paralax-image">
                                    <div class="inner">
                                        <div class="icon gradient-color-04">
                                            <div class="icon-inner">
                                                <img src="assets/images/icons/layer.svg" alt="Icon Images">
                                                <div class="image-2"><img src="assets/images/icons/icon-04.svg" alt="Shape Images"></div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <h4 class="title"><a href="single-service.html">Graphic/print design</a></h4>
                                            <p>From simple Content Management System to complex eCommerce developer, we cover it all.</p>
                                            <a class="axil-button" data-hover="Learn More" href="single-service.html">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Service  -->

                            <!-- Start Single Service  -->
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="axil-service text-start axil-control paralax-image">
                                    <div class="inner">
                                        <div class="icon gradient-color-03">
                                            <div class="icon-inner">
                                                <img src="assets/images/icons/layer.svg" alt="Icon Images">
                                                <div class="image-2"><img src="assets/images/icons/icon-01.svg" alt="Shape Images"></div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <h4 class="title"><a href="single-service.html">Video production</a></h4>
                                            <p>From simple Content Management System to complex eCommerce developer, we cover it all. </p>
                                            <a class="axil-button" data-hover="Learn More" href="single-service.html">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Service  -->

                        </div>
                        <!-- End Service Wrapper  -->
                    </div>
                </div>
                <!-- End Navigation Content  -->

            </div>
            <!-- Axil Scroll Navigation Area  -->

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
       