@extends('layouts.master') 
@section('content')

        @if(session('success'))
            <div id="successToast" class="success-toast" role="alert" aria-live="polite">
                <div class="toast-icon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="toast-content">
                    <span class="toast-title">Success</span>
                    <span class="toast-message">{{ session('success') }}</span>
                </div>
                <button type="button" class="toast-close" aria-label="Close" onclick="document.getElementById('successToast').style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <main class="main-wrapper">

            <!-- Start Contact Area  -->
            <div class="axil-contact-area axil-shape-position ax-section-gap bg-color-white">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-xl-5 col-12">
                            <div class="contact-form-wrapper">
                                <!-- Start Contact Form -->
                                <div class="axil-contact-form contact-form-style-1">
                                    <h3 class="title">Get a free Keystroke quote now</h3>

                                    <form id="contact-form" method="POST" action="{{ route('contact.store') }}">
                                        @csrf
                                        <div class="form-group">
                                            <input name="name" type="text" value="{{ old('name') }}" required>
                                            <label>Name</label>
                                            <span class="focus-border"></span>
                                        </div>
                                        <div class="form-group">
                                            <input name="email" type="email" value="{{ old('email') }}" required>
                                            <label>Email</label>
                                            <span class="focus-border"></span>
                                        </div>
                                        <div class="form-group">
                                            <input name="phone" type="text" value="{{ old('phone') }}">
                                            <label>Phone</label>
                                            <span class="focus-border"></span>
                                        </div>
                                        <div class="form-group">
                                            <textarea name="message" required>{{ old('message') }}</textarea>
                                            <label>Your message</label>
                                            <span class="focus-border"></span>
                                        </div>

                                        @if($errors->any())
                                            <div class="alert alert-danger mb-3">
                                                <ul class="mb-0">
                                                    @foreach($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div class="form-group">
                                            <input type="submit" value="Send message">
                                            <p class="form-messege"></p>
                                        </div>
                                    </form>

                                </div>
                                <!-- End Contact Form -->
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-xl-6 offset-xl-1 col-12 mt_md--40 mt_sm--40">
                            <div class="axil-address-wrapper">
                                <!-- Start Single Address  -->
                                <div class="axil-address wow move-up">
                                    <div class="inner">
                                        <div class="icon">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <div class="content">
                                            <h4 class="title">Phone</h4>
                                            <p>Our customer care is open from Mon-Fri, 10:00 am to 6:00 pm</p>
                                            <p><a class="axil-link" href="tel:1234567890">(123) 456 7890</a></p>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Address  -->
                                <!-- Start Single Address  -->
                                <div class="axil-address wow move-up mt--60 mt_sm--30 mt_md--30">
                                    <div class="inner">
                                        <div class="icon">
                                            <i class="fal fa-envelope"></i>
                                        </div>
                                        <div class="content">
                                            <h4 class="title">Email</h4>
                                            <p>Our support team will get back to in 48-h during standard business hours.
                                            </p>
                                            <p><a class="axil-link" href="mailto:example@gmail.com">example@gmail.com</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Address  -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="shape-group">
                    <div class="shape shape-01">
                        <i class="icon icon-contact-01"></i>
                    </div>
                    <div class="shape shape-02">
                        <i class="icon icon-contact-02"></i>
                    </div>
                    <div class="shape shape-03">
                        <i class="icon icon-contact-03"></i>
                    </div>
                </div>
            </div>
            <!-- End Contact Area  -->

            <!-- Start Office Location  -->
            <div class="axil-office-location-area ax-section-gap bg-color-lightest">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title text-center">
                                <span class="sub-title extra04-color wow" data-splitting>who we are</span>
                                <h2 class="title wow mb--0" data-splitting>Our office</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row mt--30">

                        <!-- Start Single Location  -->
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="axil-office-location mt--30 wow move-up">
                                <div class="thumbnail">
                                    <img src="assets/images/inner-image/contact/contact-01.jpg" alt="Location Images">
                                </div>
                                <div class="content">
                                    <h4 class="title">Virginia-HQ</h4>
                                    <p>435 Pouros Locks <br /> United States</p>
                                        <a class="axil-button btn-transparent" href="#"><span class="button-text">View on
                                            Map</span><span class="button-icon"></span></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Location  -->

                        <!-- Start Single Location  -->
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="axil-office-location mt--30 wow move-up">
                                <div class="thumbnail">
                                    <img src="assets/images/inner-image/contact/contact-02.jpg" alt="Location Images">
                                </div>
                                <div class="content">
                                    <h4 class="title">Nevada</h4>
                                    <p>46 Watsica Creek Suite 071 <br /> United States</p>
                                        <a class="axil-button btn-transparent" href="#"><span class="button-text">View on
                                            Map</span><span class="button-icon"></span></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Location  -->

                        <!-- Start Single Location  -->
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="axil-office-location mt--30 wow move-up">
                                <div class="thumbnail">
                                    <img src="assets/images/inner-image/contact/contact-01.jpg" alt="Location Images">
                                </div>
                                <div class="content">
                                    <h4 class="title">Columbia</h4>
                                    <p>7140 Wehner Tunnel <br /> Washington, D.C</p>
                                        <a class="axil-button btn-transparent" href="#"><span class="button-text">View on
                                            Map</span><span class="button-icon"></span></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Location  -->

                        <!-- Start Single Location  -->
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="axil-office-location mt--30 wow move-up">
                                <div class="thumbnail">
                                    <img src="assets/images/inner-image/contact/contact-01.jpg" alt="Location Images">
                                </div>
                                <div class="content">
                                    <h4 class="title">New Mexico</h4>
                                    <p>10 Maggie Valleys , <br /> United States</p>
                                        <a class="axil-button btn-transparent" href="#"><span class="button-text">View on
                                            Map</span><span class="button-icon"></span></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Location  -->
                    </div>
                </div>
            </div>
            <!-- End Office Location  -->


        </main>

        <style>
            .success-toast {
                position: fixed;
                right: 24px;
                bottom: 24px;
                z-index: 9999;
                display: flex;
                align-items: center;
                gap: 14px;
                min-width: 300px;
                max-width: 420px;
                padding: 16px 18px;
                border-radius: 16px;
                background: rgba(16, 24, 40, 0.92);
                border: 1px solid rgba(255, 255, 255, 0.12);
                box-shadow: 0 20px 40px rgba(15, 23, 42, 0.22);
                backdrop-filter: blur(8px);
                color: #fff;
                animation: toastIn 0.35s ease-out;
            }

            .toast-icon {
                width: 38px;
                height: 38px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #22c55e, #16a34a);
                color: #fff;
                font-size: 16px;
                box-shadow: 0 10px 22px rgba(34, 197, 94, 0.35);
            }

            .toast-content {
                display: flex;
                flex-direction: column;
                gap: 2px;
                flex: 1;
            }

            .toast-title {
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: rgba(255,255,255,0.72);
            }

            .toast-message {
                font-size: 14px;
                line-height: 1.5;
                color: #f8fafc;
            }

            .toast-close {
                background: transparent;
                border: none;
                color: rgba(255,255,255,0.75);
                font-size: 14px;
                cursor: pointer;
                padding: 4px;
            }

            .toast-close:hover {
                color: #fff;
            }

            @keyframes toastIn {
                from {
                    opacity: 0;
                    transform: translateY(16px) scale(0.96);
                }
                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            @media (max-width: 576px) {
                .success-toast {
                    right: 16px;
                    left: 16px;
                    bottom: 16px;
                    min-width: auto;
                    max-width: none;
                }
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toast = document.getElementById('successToast');
                if (toast) {
                    setTimeout(function () {
                        toast.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                        toast.style.opacity = '0';
                        toast.style.transform = 'translateY(10px)';
                        setTimeout(function () {
                            toast.style.display = 'none';
                        }, 400);
                    }, 3000);
                }
            });
        </script>

@endsection