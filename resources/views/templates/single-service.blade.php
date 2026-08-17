@extends('layouts.master')
@section('content')

<div class="main-wrapper">
    <div class="axil-breadcrumb-area breadcrumb-style-2 single-service pt--170 pb--70 theme-gradient">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1 mt_md--30 mt_sm--20">
                    <div class="inner">
                        <h2 class="title">{{ $service->name }}</h2>
                        <p>{{ $service->short_description }}</p>
                    </div>
                </div>
                <div class="col-lg-6 order-1 order-lg-2">
                    <div class="thumbnail text-start text-lg-end">
                        <div class="image-group">
                            <img class="image-1 paralax-image" src="{{ asset('assets/images/slider/single-service-02.png') }}" alt="Slider images">
                            <img class="image-2 paralax-image" src="{{ asset('assets/images/slider/single-service-01.svg') }}" alt="Slider images">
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

    <div class="axil-about-area ax-section-gap bg-color-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-xl-5 col-md-12 col-12">
                    <div class="contact-form-wrapper">
                        <div class="axil-contact-form contact-form-style-1">
                            <h3 class="title">Need help with {{ $service->name }}?</h3>
                            <form action="#">
                                <div class="form-group">
                                    <input type="text">
                                    <label>Name</label>
                                    <span class="focus-border"></span>
                                </div>
                                <div class="form-group">
                                    <input type="email">
                                    <label>Email</label>
                                    <span class="focus-border"></span>
                                </div>
                               <div class="form-group">
                                    <input type="text">
                                    <label>Phone</label>
                                    <span class="focus-border"></span>
                                </div>
                                <div class="form-group">
                                    <input type="text">
                                    <label>Message</label>
                                    <span class="focus-border"></span>
                                </div>
                                
                                <div class="form-group">
                                    <button class="axil-button btn-large btn-transparent w-100">
                                        <span class="button-text">Send Message</span><span class="button-icon"></span>
                                    </button>
                                </div>
                            </form>
                            <div class="callto-action-wrapper text-center">
                                <span class="text">Or call us now</span>
                                <span><i class="fal fa-phone-alt"></i> <a href="tel:{{ setting('phone') }}">{{ setting('phone') }}</a></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-xl-5 offset-xl-2 col-md-12 col-12 mt_md--40 mt_sm--40">
                    <div class="axil-about-inner">
                        <div class="section-title text-start">
                            <span class="sub-title extra08-color">Why We</span>
                            <h2 class="title">Choose Our Service</h2>
                            <p class="subtitle-2">Discover the reasons why businesses trust us for their software development needs.</p>
                        </div>

                        <div id="accordion" class="axil-accordion mt--15 mt_md--15 mt_sm--15">
                            <!-- 01. Book a Meeting -->
                            <div class="card">
                                <div class="card-header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne"
                                                aria-expanded="true"
                                                aria-controls="collapseOne">
                                            <i class="fal fa-calendar-check"></i>
                                            <span>Book a Meeting</span>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseOne"
                                    class="collapse show"
                                    aria-labelledby="headingOne"
                                    data-bs-parent="#accordion">

                                    <div class="card-body">
                                        Start your project by booking a meeting with our team.
                                        We discuss your business goals, requirements, ideas, budget,
                                        and project scope to understand exactly what you need.
                                    </div>

                                </div>
                            </div>


                            <!-- 02. Development Process -->
                            <div class="card">
                                <div class="card-header" id="headingTwo">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link collapsed"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseTwo"
                                                aria-expanded="false"
                                                aria-controls="collapseTwo">
                                            <i class="fal fa-code"></i>
                                            <span>Working Process</span>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseTwo"
                                    class="collapse"
                                    aria-labelledby="headingTwo"
                                    data-bs-parent="#accordion">

                                    <div class="card-body">
                                        Once the requirements are finalized, our team starts the
                                        development process. We design, develop, test, and refine
                                        the solution while keeping you updated throughout the project.
                                    </div>

                                </div>
                            </div>


                            <!-- 03. Delivery & Presentation -->
                            <div class="card">
                                <div class="card-header" id="headingThree">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link collapsed"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseThree"
                                                aria-expanded="false"
                                                aria-controls="collapseThree">
                                            <i class="fal fa-presentation"></i>
                                            <span>Delivery & Presentation</span>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseThree"
                                    class="collapse"
                                    aria-labelledby="headingThree"
                                    data-bs-parent="#accordion">

                                    <div class="card-body">
                                        After completing the development and final testing, we
                                        deliver the finished project and walk you through the key
                                        features, functionality, and overall solution.
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="axil-working-process-area ax-section-gap theme-gradient-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center mb--100 mb_sm--40 mb_md--40">
                        <span class="sub-title extra08-color wow" data-splitting>What we do</span>
                        <h2 class="title wow" data-splitting>{{ $service->heading }}</h2>
                        <p class="subtitle-2 wow" data-splitting>{{ $service->short_description }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    @foreach($service->serviceItems as $index => $item)
                        <div class="axil-working-process {{ $index % 2 === 0 ? 'mb--100 mb_md--50 mb_sm--40' : 'mb--100 text-start mb_md--50 mb_sm--40' }}">
                            @if($index % 2 === 0)
                                <div class="thumbnail">
                                    <div class="image paralax-image">
                                        @if($item->image)
                                            <img width="410" height="414" src="{{ asset($item->image) }}" alt="{{ $item->name }}">
                                        @else
                                            <img src="assets/images/process/process-0{{ ($index % 4) + 1 }}.jpg" alt="{{ $item->name }}">
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="content {{ $index % 2 !== 0 ? 'order-2 order-lg-1' : '' }}">
                                <div class="inner">
                                    <div class="section-title">
                                        <span class="process-step-number">{{ $index + 1 }}</span>
                                        <span class="sub-title extra0{{ $index + 4 }}-color">{{ $item->tag }}</span>
                                        <h2 class="title">{{ $item->name ?: $service->name }}</h2>
                                        <p class="subtitle-2">{{ $item->description ?: $service->short_description }}</p>
                                    </div>
                                </div>
                            </div>

                            @if($index % 2 !== 0)
                                <div class="thumbnail order-1 order-lg-2">
                                    <div class="image paralax-image">
                                        @if($item->image)
                                            <img width="410" height="414" src="{{ asset($item->image) }}" alt="{{ $item->name }}">
                                        @else
                                            <img src="assets/images/process/process-0{{ ($index % 4) + 1 }}.jpg" alt="{{ $item->name }}">
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="axil-call-to-action-area shape-position ax-section-gap theme-gradient">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="axil-call-to-action">
                        <div class="section-title text-center">
                            <span class="sub-title extra04-color wow" data-splitting>Let's work together</span>
                            <h2 class="title wow" data-splitting>Need a successful project?</h2>
                            <a class="axil-button btn-large btn-transparent" href="#"><span class="button-text">Estimate Project</span><span class="button-icon"></span></a>
                            <div class="callto-action">
                                <span class="text wow" data-splitting>Or call us now</span>
                                <span class="wow" data-splitting><i class="fal fa-phone-alt"></i> <a href="#">(123) 456 7890</a></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="shape-group">
            <div class="shape shape-01"><i class="icon icon-shape-14"></i></div>
            <div class="shape shape-02"><i class="icon icon-shape-09"></i></div>
            <div class="shape shape-03"><i class="icon icon-shape-10"></i></div>
            <div class="shape shape-04"><i class="icon icon-shape-11"></i></div>
        </div>
    </div>
</div>

@endsection