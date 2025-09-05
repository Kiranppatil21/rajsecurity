<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Raj Security Services')</title>

    @if(isset($page))
        <meta name="description" content="{{ $page->meta_description ?? 'Professional security services for your safety and peace of mind.' }}">
        <meta name="keywords" content="{{ $page->meta_keywords ?? 'security services, protection, bodyguard, event security' }}">
    @endif

    <!-- Bootstrap CSS -->
   <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/frontend.css') }}" rel="stylesheet">
 
<link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
	<link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
	<link rel="stylesheet" href="{{ asset('css/animate.css') }}">

	<link rel="stylesheet" href="{{ asset('css/meanmenu.min.css') }}">
	<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('css/main2.css') }}">

    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
            <img style="height:100px !important" src="./images/logo/Raj Security logo.webp" loading="lazy" alt="Logo">    
          
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    @foreach($menuPages as $page)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 76px;">
        @yield('content')
    </main>

    <footer class="bg-dark text-white">
        <div class="container py-4">
           <div class="footer-sec">
            <div class="container">
                <div class="row"></div><br><br>

                <!-- Address -->
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="footer-wedget-one">
                            <a href="{{ route('home') }}">
                                <img style="height:100px !important" src="./images/logo/Raj Security logo.webp" loading="lazy" alt="Logo"> 
                               
                            </a>
                            <p style="text-align: justify;">
                                We are in this field since 2006 there are many satisfied customers you may refer.
                                We provide CCTV Camera, Biometric Systems, for further security. Video Conference systems
                                are also installed by us to communicate with each other.
                            </p>
                            <div class="footer-social-profile">
                                <ul>
                                    <li>
                                        <a href="https://www.facebook.com/rajsecuritrsfmpl" aria-label="facebook link">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.instagram.com/" aria-label="instagram link">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" aria-label="twitter link">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="footer-widget-menu">
                            <h2>Quick links</h2>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ url('about') }}">About Us</a></li>
                                <li><a href="{{ url('services') }}">Services</a></li>
                                <li><a href="{{ url('termsandconditions') }}">T&amp;C</a></li>
                                <li><a href="{{ url('clients') }}">Clients</a></li>
                                <li><a href="{{ url('careers') }}">Careers</a></li>
                                <li><a href="{{ url('gallery') }}">Gallery</a></li>
                                <li><a href="{{ url('contact') }}">Contact Us</a></li>
                                <li><a href="http://blog.rajsecurityservices.com/">Blog</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="footer-widget-menu">
                            <h2>Services</h2>
                            <ul>
                                <li><a href="{{ url('service/residential') }}">Residential Security Services</a></li>
                                <li><a href="{{ url('service/commercial') }}">Commercial Security Services</a></li>
                                <li><a href="{{ url('service/industrial') }}">Industrial Security Services</a></li>
                                <li><a href="{{ url('service/event') }}">Event Security Services</a></li>
                                <li><a href="{{ url('service/bodyguard') }}">Personal Bodyguard Services</a></li>
                                <li><a href="{{ url('service/cctv') }}">CCTV Monitoring & Surveillance</a></li>
                                <li><a href="{{ url('service/fire-watch') }}">Fire Watch Security</a></li>
                                <li><a href="{{ url('service/patrol') }}">Mobile Patrol Security</a></li>
                                <li><a href="{{ url('service/construction') }}">Construction Site Security</a></li>
                                <li><a href="{{ url('service/retail') }}">Retail Security Services</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="footer-wedget-four">
                            <h2>Corporate Office</h2>
                            <div class="inner-box">
                                <div class="media">
                                    <div class="inner-item">
                                        <div class="media-left">
                                            <span class="icon">
                                                <i class="fa fa-phone"></i>&nbsp;020-46761713<br>
                                                <i class="fa fa-phone"></i>&nbsp;+919970053346<br>
                                                <i class="fa fa-phone"></i>&nbsp;+919859522522
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="media">
                                    <div class="inner-item">
                                        <div class="media-left">
                                            <span class="icon">
                                                <i class="fa fa-envelope"></i>&nbsp;admin@rajsecurityservices.com<br>
                                                <i class="fa fa-envelope"></i>&nbsp;raj.service11@gmail.com
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
            <hr>
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Raj Security and Facilty Management Pvt Ltd . All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    @stack('scripts')
</body>
</html>
