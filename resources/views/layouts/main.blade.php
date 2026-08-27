<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TEXFORGE - ' . __('PRECISION TEXTILE & GARMENT MANUFACTURING'))</title>
    <meta name="description" content="@yield('meta_description', __('Vertically integrated garment and textile production delivering certified quality for global enterprises and dynamic clothing brands.'))">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="@yield('body_class', '')">
    <!-- Seamless Page Transition Preloader -->
    <div id="page-loader" class="page-loader-overlay">
        <div class="loader-content text-center">
            <div class="loader-brand-text">TEXFORGE</div>
            <div class="loader-progress-bar">
                <div class="loader-progress-inner"></div>
            </div>
        </div>
    </div>

    <!-- Sleek Minimalist Navbar (Transparent to Solid on Scroll) -->
    <nav class="navbar navbar-expand-lg navbar-minimal">
        <div class="container">
            <a class="brand-text" href="{{ route('public.home') }}">
                TEXFORGE
                <span class="brand-sub">{{ __('TEXTILE MANUFACTURING') }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarMinimal" aria-controls="mainNavbarMinimal" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbarMinimal">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}" href="{{ route('public.home') }}">
                            {{ __('Home') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}" href="{{ route('public.about') }}">
                            {{ __('About & Capacity') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.portfolio') ? 'active' : '' }}" href="{{ route('public.portfolio') }}">
                            {{ __('Portfolio') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.articles*') ? 'active' : '' }}" href="{{ route('public.articles') }}">
                            {{ __('Insights') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}" href="{{ route('public.contact') }}">
                            {{ __('Contact') }}
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <!-- Language Switcher Toggle (ID / EN) -->
                    <div class="lang-switch-toggle" aria-label="Language Switcher">
                        <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() == 'id' ? 'active' : '' }}" title="Bahasa Indonesia">
                            ID
                        </a>
                        <span>/</span>
                        <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}" title="English">
                            EN
                        </a>
                    </div>

                    <a href="{{ route('public.contact') }}" class="btn btn-nav-action">
                        {{ __('Get in Touch') }}
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main>
        @yield('content')
    </main>

    <!-- Ultra-Minimalist High-End Footer -->
    <footer class="footer-minimal">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-4">
                <div>
                    <a href="{{ route('public.home') }}" class="footer-brand d-block mb-1">
                        TEXFORGE
                    </a>
                    <span class="text-secondary small tracking-wide">{{ __('PRECISION TEXTILE & GARMENT MANUFACTURING') }}</span>
                </div>

                <ul class="footer-nav-list">
                    <li><a href="{{ route('public.home') }}">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('public.about') }}">{{ __('About') }}</a></li>
                    <li><a href="{{ route('public.portfolio') }}">{{ __('Portfolio') }}</a></li>
                    <li><a href="{{ route('public.articles') }}">{{ __('Insights') }}</a></li>
                    <li><a href="{{ route('public.contact') }}">{{ __('Contact') }}</a></li>
                </ul>

                <div>
                    <a href="mailto:{{ $settings['email'] ?? 'commercial@texforge.co.id' }}" class="text-white text-decoration-none fw-semibold small tracking-wide">
                        {{ $settings['email'] ?? 'commercial@texforge.co.id' }}
                    </a>
                </div>
            </div>

            <!-- Footer Bottom Row -->
            <div class="footer-bottom-row d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div>
                    &copy; {{ date('Y') }} <strong>{{ $settings['company_name'] ?? 'PT TEXFORGE INDUSTRI TEKSTIL' }}</strong>. All rights reserved.
                </div>
                <div class="d-flex gap-4 small align-items-center">
                    <a href="{{ route('public.about') }}" class="text-secondary text-decoration-none hover-white">ISO 9001:2015</a>
                    <span class="text-secondary">&bull;</span>
                    <a href="{{ route('public.about') }}" class="text-secondary text-decoration-none hover-white">OEKO-TEX 100</a>
                    <span class="text-secondary">&bull;</span>
                    @auth
                        <a href="{{ route('home') }}" class="text-white text-decoration-none fw-semibold">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-secondary text-decoration-none hover-white">
                            <i class="bi bi-lock me-1"></i> Staff Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    <script>
        // High-reliability page enter transition
        function dismissPageLoader() {
            var loader = document.getElementById('page-loader');
            if (loader) {
                loader.style.opacity = '0';
                loader.style.visibility = 'hidden';
                loader.style.pointerEvents = 'none';
                loader.classList.add('is-hidden');
            }
        }
        window.addEventListener('load', dismissPageLoader);
        window.addEventListener('pageshow', dismissPageLoader);
    </script>

    @stack('scripts')
</body>
</html>
