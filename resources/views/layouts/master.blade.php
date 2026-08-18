<!doctype html>
<html class="no-js" lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ setting('meta_title') ?: setting('site_name') ?: 'Fourtent' }}</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="{{ setting('meta_description') ?: 'Fourtent helps brands grow with video editing, digital marketing, and data analytics solutions.' }}">
    <meta name="keywords" content="{{ setting('meta_keywords') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ setting('site_favicon') ? asset(setting('site_favicon')) : asset('assets/images/favicon.ico') }}">
    <!-- CSS
	============================================ -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/plugins.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

    <div class="main-content">
        <div id="my_switcher" class="my_switcher">
            <ul>
                <li>
                    <a href="javascript: void(0);" data-theme="light" class="setColor light">
                        <img src="{{ asset('assets/images/about/sun-01.svg') }}" alt="Sun images"><span title="Light Mode"> Light</span>
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);" data-theme="dark" class="setColor dark">
                        <img src="{{ asset('assets/images/about/vector.svg') }}" alt="Vector Images"><span title="Dark Mode"> Dark</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- Start Header -->
        <header class="ax-header haeder-default  light-logo-version header-transparent axil-header-sticky">
            <div class="header-wrapper">
                <div class="container-fluid plr--100 plr_lg--30 plr_md--30 plr_sm--10">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-xl-3 col-md-6 col-sm-6 col-8 header-left">
                            <div class="logo">
                                <a href="{{ route('index') }}">
                                    @if(setting('site_logo'))
                                        <img src="{{ asset(setting('site_logo')) }}" alt="{{ setting('site_name') ?: 'Site Logo' }}" style="max-height: 50px; width: auto;">
                                    @else
                                        <svg width="281px" height="60px" viewBox="0 0 281 60" version="1.1">
                                            <title>Logo</title>
                                            <desc>Created with Sketch.</desc>
                                            <g id="Symbols" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <g transform="translate(-315.000000, -40.000000)">
                                                    <g>
                                                        <g id="logo" transform="translate(315.000000, 40.000000)">
                                                            <text id="Keystroke-Startup-la" font-family="DMSans-Bold, DM Sans" font-size="20" font-weight="bold" fill="#000248">
                                                                <tspan x="75" y="24">{{ setting('site_name') ?: 'Fourtent' }}</tspan>
                                                                <tspan x="175.14" y="24.5001221" font-family="DMSans-Regular, DM Sans" font-weight="normal"></tspan>
                                                                <tspan x="76.16" y="49.5001221" font-family="DMSans-Regular, DM Sans" font-size="18" font-weight="normal">{{ setting('site_tagline') ?: 'Growth studio' }}</tspan>
                                                            </text>
                                                            <g id="Favicon">
                                                                <rect id="Base" fill="#702FFF" x="0" y="0" width="60" height="60" rx="14"></rect>
                                                                <g id="Group-3" transform="translate(15.000000, 11.000000)">
                                                                    <circle id="icon-oval-lg" class="icon-oval-lg" stroke="#FFFFFF" stroke-width="7" cx="15" cy="15" r="11.5"></circle>
                                                                    <circle id="icon-oval-sm" class="icon-oval-sm" fill="#FFFFFF" cx="4" cy="34" r="4"></circle>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g>
                                        </svg>
                                    @endif
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-7 col-xl-6 d-none d-lg-block">
                            <div class="mainmenu-wrapepr justify-content-center">
                                <!-- Start Mainmanu Nav -->
                                <nav class="mainmenu-nav d-none d-lg-block">
                                    <ul class="mainmenu">
                                        <li class="active"><a href="{{ route('index') }}">Home</a></li>
                                        <li class="has-dropdown"><a href="{{ route('services') }}">Services</a>
                                            <ul class="axil-submenu">
                                                @foreach ($services as $service)
                                                    <li><a href="{{ route('service-details', $service->slug) }}">{{ $service->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        </li>
                                        <li><a href="{{ route('about') }}">About Us</a></li>
                                        <li class=""><a href="{{ route('blog') }}">Blog</a></li>
                                        <li class=""><a href="{{ route('portfolio') }}">Portfolio</a></li>
                                        <li><a href="{{ route('contact') }}">Contact</a></li>
                                    </ul>
                                </nav>
                                <!-- End Mainmanu Nav -->
                            </div>
                        </div>
                        <div class="col-lg-2 col-xl-3 col-md-6 col-sm-6 col-4 header-right">

                            <!-- Start Header Extra  -->
                            <div class="axil-header-extra d-flex align-items-center justify-content-end">
                                <!-- Start Search Area -->
                                <div class="ax-search-area ml--20">
                                    <a class="search-trigger" href="#"><i class="fas fa-search"></i></a>
                                </div>
                                <!-- End Search Area -->

                                <!-- Start Hamburger -->
                                <div class="ax-hamburger ml--40 ml_lg--20 d-none d-lg-block">
                                    <a class="axil-menuToggle ax-hamburger-trigger" id="side-nav-toggler" href="#">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </a>
                                </div>
                                <!-- End Hamburger -->

                                <!-- Start Menu Bar  -->
                                <div class="ax-menubar popup-navigation-activation d-block d-lg-none ml_sm--20 ml_md--20">
                                    <div>
                                        <i></i>
                                    </div>
                                </div>
                                <!-- End Menu Bar  -->

                                <!-- Start Search Area  -->
                                <div class="axil-search-area">
                                    <form action="{{ route('blog') }}" method="GET" class="axil-searchbar">
                                        <div class="search-field">
                                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Here...">
                                            <button class="navbar-search-btn" type="submit"><i class="fal fa-search"></i></button>
                                        </div>
                                        <a href="#" class="navbar-search-close"><i class="fal fa-times"></i></a>
                                    </form>
                                </div>
                                <!-- End Search Area  -->
                            </div>
                            <!-- End Header Extra  -->

                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Start Header -->
        <!-- Start Popup Mobile Menu -->
        <div class="popup-mobile-manu">
            <div class="inner">
                <div class="mobileheader">
                    <div class="logo">
                        <a href="{{ route('index') }}">
                            @if(setting('site_logo'))
                                <img src="{{ asset(setting('site_logo')) }}" alt="{{ setting('site_name') ?: 'Site Logo' }}" style="max-height: 50px; width: auto;">
                            @else
                                <svg width="281px" height="60px" viewBox="0 0 281 60" version="1.1">
                                    <title>Logo</title>
                                    <desc>Created with Sketch.</desc>
                                    <g id="Symbols" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g transform="translate(-315.000000, -40.000000)">
                                            <g>
                                                <g id="logo" transform="translate(315.000000, 40.000000)">
                                                    <text id="Keystroke-Startup-la" font-family="DMSans-Bold, DM Sans" font-size="20" font-weight="bold" fill="#000248">
                                                        <tspan x="75" y="24">{{ setting('site_name') ?: 'Fourtent' }}</tspan>
                                                        <tspan x="175.14" y="24.5001221" font-family="DMSans-Regular, DM Sans" font-weight="normal"></tspan>
                                                        <tspan x="76.16" y="49.5001221" font-family="DMSans-Regular, DM Sans" font-size="18" font-weight="normal">{{ setting('site_tagline') ?: 'Growth studio' }}</tspan>
                                                    </text>
                                                    <g id="Favicon">
                                                        <rect id="Base" fill="#702FFF" x="0" y="0" width="60" height="60" rx="14"></rect>
                                                        <g id="Group-3" transform="translate(15.000000, 11.000000)">
                                                            <circle id="icon-oval-lg" class="icon-oval-lg" stroke="#FFFFFF" stroke-width="7" cx="15" cy="15" r="11.5"></circle>
                                                            <circle id="icon-oval-sm" class="icon-oval-sm" fill="#FFFFFF" cx="4" cy="34" r="4"></circle>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            @endif
                        </a>
                    </div>
                    <a class="close-menu" href="#"></a>
                </div>
                <div class="menu-item">
                    <ul class="mainmenu-item">
                        <li class=""><a href="{{ route('index') }}">Home</a>
                           
                        </li>
                        <li class="has-children"><a href="{{ route('services') }}">Services</a>
                            <ul class="submenu">
                                @foreach ($services as $service)
                                    <li><a href="{{ route('service-details', $service->slug) }}">{{ $service->name }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li class=""><a href="{{ route('blog') }}">Blog</a></li>
                        <li class=""><a href="{{ route('portfolio') }}">Portfolio</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>

            </div>
        </div>
        <!-- End Popup Mobile Menu -->
        <!-- Start Sidebar Area  -->
        <div class="side-nav">
            <div class="side-nav-inner">
                <!-- Start Search Bar  -->
                <form action="{{ route('blog') }}" method="GET" class="side-nav-search-form">
                    <div class="form-group search-field">
                        <input type="text" class="search-field" name="search" value="{{ request('search') }}" placeholder="Search...">
                        <button class="side-nav-search-btn" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
                <!-- End Search Bar  -->

                <!-- Start Side Content  -->
                <div class="side-nav-content">
                    <div class="row ">
                        <!-- Start Left Bar  -->
                        <div class="col-lg-5 col-xl-6 col-12">
                            <ul class="main-navigation">
                                @foreach ($sidebar_blogs->take(5) as $post)
                                    <li><a href="{{ route('blog-details', $post->slug) }}">{{ Str::limit($post->title, 20) }}</a></li>
                                @endforeach

                                
                            </ul>
                        </div>
                        <!-- End Left Bar  -->

                        <!-- Start Right Bar  -->
                        <div class="col-lg-7 col-xl-6 col-12">
                            <div class="axil-contact-info-inner">

                                <!-- Start Single Address  -->
                                <div class="axil-contact-info">
                                    <address class="address">
                                        <span class="title">Contact Information</span>
                                        <p>{{ setting('site_name') ?: 'Fourtent Studio' }}<br> {{ setting('address') ?: 'Dhaka, Bangladesh' }}</p>
                                    </address>
                                    <address class="address">
                                        <span class="title">We're Available 24/7. Call Now.</span>
                                        <p><a class="tel" href="tel:{{ setting('phone') ?: '+8801700000000' }}"><i class="fas fa-phone"></i> {{ setting('phone') ?: '+880 1700-000000' }}</a></p>
                                        <p><a class="tel" href="mailto:{{ setting('email') ?: 'hello@fourtent.com' }}"><i class="fas fa-envelope"></i> {{ setting('email') ?: 'hello@fourtent.com' }}</a></p>
                                    </address>
                                </div>
                                <!-- End Single Address  -->

                                <!-- Start Single Address  -->
                                <div class="axil-contact-info">
                                    <h5 class="title">Find us here</h5>
                                    <div class="contact-social-share d-flex align-items-center">
                                        <ul class="social-share style-rounded">
                                            @if(setting('facebook'))<li><a href="{{ setting('facebook') }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a></li>@endif
                                            @if(setting('twitter'))<li><a href="{{ setting('twitter') }}" target="_blank" rel="noopener"><i class="fab fa-x-twitter"></i></a></li>@endif
                                            @if(setting('instagram'))<li><a href="{{ setting('instagram') }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a></li>@endif
                                            @if(setting('linkedin'))<li><a href="{{ setting('linkedin') }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a></li>@endif
                                            @if(setting('youtube'))<li><a href="{{ setting('youtube') }}" target="_blank" rel="noopener"><i class="fab fa-youtube"></i></a></li>@endif
                                        </ul>
                                    </div>

                                </div>
                                <!-- End Single Address  -->
                            </div>
                        </div>
                        <!-- End Right Bar  -->
                    </div>
                </div>
                <!-- End Side Content  -->
                <!-- End of .side-nav-inner -->
                <div class="close-sidenav" id="close-sidenav">
                    <button class="close-button"><i class="fal fa-times"></i></button>
                </div>
            </div>
        </div>
        <!-- End Sidebar Area  -->
@yield('content')
 <!-- Start Footer Area -->
        <footer class="axil-footer footer-default theme-gradient-2">
            <div class="bg_image--2">
                <!-- Start Social Icon -->
                <div class="ft-social-icon-wrapper ax-section-gapTop">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <ul class="ft-social-share d-flex justify-content-center liststyle flex-wrap">
                                    @if(setting('facebook'))
                                        <li><a href="{{ setting('facebook') }}"><i class="fab fa-facebook-f"></i></a></li>
                                    @endif
                                    @if(setting('twitter'))
                                        <li><a href="{{ setting('twitter') }}"><i class="fab fa-x-twitter"></i></a></li>
                                    @endif
                                    @if(setting('pinterest'))
                                        <li><a href="{{ setting('pinterest') }}"><i class="fab fa-pinterest-p"></i></a></li>
                                    @endif
                                    @if(setting('linkedin'))
                                        <li><a href="{{ setting('linkedin') }}"><i class="fab fa-linkedin-in"></i></a></li>
                                    @endif
                                    @if(setting('instagram'))
                                        <li><a href="{{ setting('instagram') }}"><i class="fab fa-instagram"></i></a></li>
                                    @endif
                                    @if(setting('youtube'))
                                        <li><a href="{{ setting('youtube') }}"><i class="fab fa-youtube"></i></a></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Social Icon -->
                <!-- Start Footer Top Area -->
                <div class="footer-top ax-section-gap">
                    <div class="container">
                        <div class="row">
                            <!-- Start Single Widget -->
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="footer-widget-item axil-border-right">
                                    <h2>Get in touch!</h2>
                                    <p>{{ setting('footer_text') ?: 'Fourtent helps businesses grow with creative video, smarter digital marketing, and data-backed strategy.' }}</p>
                                        <div class="axil-newsletter">
                                            <form class="newsletter-form" id="newsletter-form" method="POST" action="{{ route('newsletter.subscribe') }}">
                                                @csrf
                                                <input type="email" name="email" placeholder="Email" required>
                                                <button type="submit" class="axil-button btn-transparent"><span class="button-text">Subscribe</span><span class="button-icon"></span></button>
                                            </form>
                                            <div class="newsletter-message mt-2" style="display:none;"></div>
                                        </div>
                                </div>
                            </div>
                            <!-- End Single Widget -->

                            <!-- Start Single Widget -->
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mt_mobile--30">
                                <div class="footer-widget-item">
                                    <h6 class="title">Services</h6>
                                    <div class="footer-menu-container">
                                        <ul class="ft-menu liststyle link-hover">
                                            @foreach ($services->take(4) as $service)
                                                <li><a href="{{ route('service-details', $service->slug) }}">{{ $service->name }}</a></li>
                                            @endforeach
                                            
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Widget -->

                            <!-- Start Single Widget -->
                            <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-12 mt_lg--30 mt_md--30 mt_sm--30">
                                <div class="footer-widget-item">
                                    <h6 class="title">Resourses</h6>
                                    <div class="footer-menu-container">
                                        <ul class="ft-menu liststyle link-hover">
                                            <li><a href="{{ route('blog') }}">Blog</a></li>
                                            <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
                                            <li><a href="{{ route('about') }}">About Us</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Widget -->

                            <!-- Start Single Widget -->
                            <div class="col-xl-1 col-lg-6 col-md-6 col-sm-6 col-12 mt_lg--30 mt_md--30 mt_sm--30">
                                <div class="footer-widget-item widget-support">
                                    <h6 class="title">Support</h6>
                                    <div class="footer-menu-container">
                                        <ul class="ft-menu liststyle link-hover">
                                            <li><a href="{{ route('contact') }}">Contact</a></li>
                                            <li><a href="#">Privacy Policy</a></li>
                                            <li><a href="#">Sitemap</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Widget -->
                        </div>
                    </div>
                </div>
                <!-- End Footer Top Area -->
                <!-- Start Copyright -->
                <div class="copyright copyright-default">
                    <div class="container">
                        <div class="row row--0 ptb--20 axil-basic-thine-line">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="inner text-center text-md-start">
                                    <p>{{ setting('copyright_text') ?: '© 2026. All rights reserved by Fourtent.' }}</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="quick-contact">
                                    <ul class="link-hover d-flex justify-content-center justify-content-md-end liststyle">
                                        <li><a data-hover="Privacy Policy" href="privacy-policy.html">Privacy Policy</a></li>
                                        <li><a href="#">Terms of Use</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Copyright -->
            </div>
        </footer>
        <!-- End Footer Area -->
    </div>
    <!-- JS
============================================ -->

    <!-- Modernizer JS -->
    <script src="{{ asset('assets/js/vendor/modernizr.min.js') }}"></script>
    <!-- jQuery JS -->
    <script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/js/vendor/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.js') }}"></script>
    <script src="{{ asset('assets/js/counterup.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.js') }}"></script>
    <script src="{{ asset('assets/js/tilt.js') }}"></script>
    <script src="{{ asset('assets/js/anime.js') }}"></script>
    <script src="{{ asset('assets/js/tweenmax.js') }}"></script>
    <script src="{{ asset('assets/js/slipting.js') }}"></script>
    <script src="{{ asset('assets/js/scrollmagic.js') }}"></script>
    <script src="{{ asset('assets/js/addindicators.js') }}"></script>
    <script src="{{ asset('assets/js/slick.js') }}"></script>
    <script src="{{ asset('assets/js/youtube.js') }}"></script>
    <script src="{{ asset('assets/js/countdown.js') }}"></script>
    <script src="{{ asset('assets/js/scrollup.js') }}"></script>
    <script src="{{ asset('assets/js/stickysidebar.js') }}"></script>
    <script src="{{ asset('assets/js/js.cookie.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.style.switcher.js') }}"></script>
    <script src="{{ asset('assets/js/contactform.js') }}"></script>
    <!-- Plugins JS -->
    <script src="{{ asset('assets/js/plugins/plugins.min.js') }}"></script>
    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script>
        $(document).ready(function () {
            $('#newsletter-form').on('submit', function (e) {
                e.preventDefault();

                var form = $(this);
                var messageBox = $('.newsletter-message');
                var email = form.find('input[name="email"]').val();

                if (!email) {
                    messageBox
                        .removeClass('success')
                        .addClass('error')
                        .text('Please enter a valid email address.')
                        .show();
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: form.attr('action'),
                    data: form.serialize(),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                }).done(function (response) {
                    messageBox
                        .removeClass('error')
                        .addClass('success')
                        .text(response.message || 'Subscribed successfully.')
                        .show();
                    form[0].reset();
                }).fail(function (xhr) {
                    var errorMessage = 'Something went wrong. Please try again.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.email) {
                        errorMessage = xhr.responseJSON.errors.email[0];
                    }

                    messageBox
                        .removeClass('success')
                        .addClass('error')
                        .text(errorMessage)
                        .show();
                });
            });
        });
    </script>

    <style>
        .newsletter-message {
            font-size: 13px;
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 8px;
            display: none;
        }
        .newsletter-message.success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }
        .newsletter-message.error {
            color: #b91c1c;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }
    </style>

</body>


</html>
