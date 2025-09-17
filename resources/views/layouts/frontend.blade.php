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
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"> -->
    <!-- Custom CSS -->
     <!-- In your <head> -->

<!-- Just before </body> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
    <style>
        nav.nav-link{
    color: #f8f9fa !important;
}
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top" style="background-color: #01081a !important; color: #f8f9fa !important;">
        <div class="container">
            <a class="navbar-brand" style="height: auto important;" href="{{ route('home') }}">
            <img style="height:100px !important" src="./images/logo/Raj Security logo.webp" loading="lazy" alt="Logo">    
          
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
        @foreach($headerPages as $page)
            <li class="nav-item">
                <a class="nav-link" href="{{ route('page.show', $page->slug) }}">
                    {{ $page->title }}
                </a>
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

   @include('partials.footer')
<!--------------------------------------------- whatsup and call tab ---------------------------------------------->
<a target="blank"
	href="https://api.whatsapp.com/send?phone=+91%208411950503&text=Hi%20there!%20I%20am%20interested%20in%20your%20service%20:)"
	class="stt2">
	<img src="img/w1.png" alt="What's up" /></a>

<a href="tel:+919859522522" aria-label="phone" class="stt">
	<i class="fa fa-phone fa-spin" style="font-size: 35px; margin-top: 11px; color: #fff"></i></a>
<!--------------------------------------------- whatsup and call tab end ---------------------------------------------->
<div class="footer-bottom-sec" style="100%">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-lg-12  col-sm-12">
					<div class="copy-right">
						<p> Copyright © {{ date('Y') }} <span><a href="index.html" style="color: #fff;">Raj Security and Facilty
									Management Pvt Ltd</a></span> |
							All Rights Reserved
							| Powered by <span><a href="https://searchsolutiontechnology.com/" style="color: #fff;"> Search Solution Technology
								</a></span></p>
					</div>
				</div>
			</div>
		</div>
	</div>
    <!-- Bootstrap JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    @stack('scripts')
</body>
</html>
