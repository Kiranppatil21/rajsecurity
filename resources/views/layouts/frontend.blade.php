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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/frontend.css') }}" rel="stylesheet">
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-shield-alt me-2"></i>Raj Security Services
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <!-- Dynamic menu items can be added here based on pages -->
                        <ul class="navbar-nav ms-auto">
                           <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                           @foreach($menuPages as $page)
                            <li class="nav-item"><a class="nav-link" href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a></li>
                            @endforeach
                        </ul>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 76px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-shield-alt me-2"></i>Raj Security Services</h5>
                    <p>Professional security solutions for your safety and peace of mind.</p>
                </div>
                <div class="col-md-6">
                    <h6>Contact Info</h6>
                    <p><i class="fas fa-envelope me-2"></i>contact@rajsecurityservices.com</p>
                    <p><i class="fas fa-phone me-2"></i>+1-234-567-8900</p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Raj Security Services. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
