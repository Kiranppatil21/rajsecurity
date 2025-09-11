<footer class="text-white py-5 mt-5">
    <div class="container-fluid">
        <div class="row" style="margin-left: 5%;">

            <!-- About / Logo / Social -->
            <div class="col-md-3 mb-4">
                @if(!empty($footerSettings) && $footerSettings->logo_path)
                    <img src="{{ asset($footerSettings->logo_path) }}" alt="Company Logo" style="max-width:100px;">
                @else
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="max-width:100px;">
                @endif

                <p class="mt-3" style="min-height:120px;">
                    {{ $footerSettings->about_text ?? 'About info not set. Please update from admin.' }}
                </p>

                <div>
                    @if(!empty($footerSettings) && $footerSettings->facebook_url)
                        <a href="{{ $footerSettings->facebook_url }}" class="btn btn-outline-light me-2" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    @endif
                    @if(!empty($footerSettings) && $footerSettings->instagram_url)
                        <a href="{{ $footerSettings->instagram_url }}" class="btn btn-outline-light me-2" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif
                    @if(!empty($footerSettings) && $footerSettings->twitter_url)
                        <a href="{{ $footerSettings->twitter_url }}" class="btn btn-outline-light" target="_blank">
                            <i class="fab fa-twitter"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3 mb-4">
                <h2 class="mb-3 fw-bold" style="color: white;">Quick Links</h2>
                <ul class="list-unstyled">
                    @forelse($footerLinks as $page)
                        <li>
                            <a href="{{ route('page.show', $page->slug) }}" class="text-white text-decoration-none">
                                <span class="text-warning me-2">&raquo;</span>{{ $page->title }}
                            </a>
                        </li>
                    @empty
                        <li class="text-muted">No links configured.</li>
                    @endforelse
                </ul>
            </div>

            <!-- Services -->
            <div class="col-md-3 mb-4">
                <h2 class="mb-3 fw-bold" style="color: white;">Services</h2>
                <ul class="list-unstyled">
                    @forelse($footerServices as $page)
                        <li>
                            <a href="{{ route('page.show', $page->slug) }}" class="text-white text-decoration-none">
                                <span class="text-warning me-2">&raquo;</span>{{ $page->title }}
                            </a>
                        </li>
                    @empty
                        <li class="text-muted">No services configured.</li>
                    @endforelse
                </ul>
            </div>

            <!-- Corporate Office -->
            <div class="col-md-3 mb-4">
                <h2 class="mb-3 fw-bold" style="color: white;">Corporate Office</h2>
                <div>
                    @if(!empty($footerSettings))
                        @if($footerSettings->phone1)
                            <div class="mb-1"><i class="fas fa-phone-alt text-warning"></i> {{ $footerSettings->phone1 }}</div>
                        @endif
                        @if($footerSettings->phone2)
                            <div class="mb-1"><i class="fas fa-mobile-alt text-warning"></i> {{ $footerSettings->phone2 }}</div>
                        @endif
                        @if($footerSettings->phone3)
                            <div class="mb-1"><i class="fas fa-mobile-alt text-warning"></i> {{ $footerSettings->phone3 }}</div>
                        @endif
                        @if($footerSettings->email1)
                            <div class="mb-1"><i class="fas fa-envelope text-warning"></i> {{ $footerSettings->email1 }}</div>
                        @endif
                        @if($footerSettings->email2)
                            <div class="mb-1"><i class="fas fa-envelope text-warning"></i> {{ $footerSettings->email2 }}</div>
                        @endif
                    @else
                        <div class="text-muted">Corporate info not set.</div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</footer>
