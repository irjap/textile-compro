@extends('layouts.main')

@section('title', 'TEXFORGE - ' . __('PRECISION TEXTILE & GARMENT MANUFACTURING'))
@section('meta_description', __('Vertically integrated garment and textile production delivering certified quality for global enterprises and dynamic clothing brands.'))
@section('body_class', 'page-home')

@section('content')
<!-- Fullscreen Hero Carousel -->
<section class="hero-slider-section">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
        <!-- Indicators (Minimal Dashes) -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1920&q=85');">
                <div class="slide-content-wrap">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-9 col-lg-10">
                                <span class="hero-slide-badge">{{ __('Solusi Tekstil Terintegrasi') }}</span>
                                <h1 class="hero-slide-title">{{ __('Engineered Fabrics. Impeccable Craft.') }}</h1>
                                <p class="hero-slide-sub">
                                    {{ __('Vertically integrated garment and textile production delivering certified quality for global enterprises and dynamic clothing brands.') }}
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="#services" class="btn btn-minimal-white">
                                        {{ __('Discover Solutions') }}
                                    </a>
                                    <a href="{{ route('public.portfolio') }}" class="btn btn-minimal-outline-white">
                                        {{ __('View Portfolio') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=1920&q=85');">
                <div class="slide-content-wrap">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-9 col-lg-10">
                                <span class="hero-slide-badge">{{ __('Corporate Uniform Solutions') }}</span>
                                <h2 class="hero-slide-title">{{ __('Built for Performance and Distinction.') }}</h2>
                                <p class="hero-slide-sub">
                                    {{ __('Certified flame-retardant workwear, executive office suiting, and specialized industrial uniforms.') }}
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="#services" class="btn btn-minimal-white">
                                        {{ __('Explore B2B Solutions') }}
                                    </a>
                                    <a href="{{ route('public.contact') }}" class="btn btn-minimal-outline-white">
                                        {{ __('Request RFQ') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=1920&q=85');">
                <div class="slide-content-wrap">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-9 col-lg-10">
                                <span class="hero-slide-badge">{{ __('Brand & Clothing Line Manufacturing') }}</span>
                                <h2 class="hero-slide-title">{{ __('Full-Package OEM / ODM for Modern Brands.') }}</h2>
                                <p class="hero-slide-sub">
                                    {{ __('Heavyweight streetwear, bespoke fleece, and sustainable fabrics crafted with export-grade precision.') }}
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="#services" class="btn btn-minimal-white">
                                        {{ __('Explore Maklon Services') }}
                                    </a>
                                    <a href="{{ route('public.contact') }}" class="btn btn-minimal-outline-white">
                                        {{ __('Consult with Us') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- Trust Section: Minimalist Client Logo Row -->
<section class="clients-logo-strip">
    <div class="container">
        <div class="text-center mb-4">
            <span class="eyebrow-tag">{{ __('Trusted by Industry Leaders') }}</span>
        </div>
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-4 col-md-2 text-center">
                <div class="client-logo-item">PETRO ENERGI</div>
            </div>
            <div class="col-4 col-md-2 text-center">
                <div class="client-logo-item">BANK MANDIRI</div>
            </div>
            <div class="col-4 col-md-2 text-center">
                <div class="client-logo-item">URBN LABEL</div>
            </div>
            <div class="col-4 col-md-2 text-center">
                <div class="client-logo-item">SILOAM HEALTH</div>
            </div>
            <div class="col-4 col-md-2 text-center">
                <div class="client-logo-item">THE MULIA</div>
            </div>
            <div class="col-4 col-md-2 text-center">
                <div class="client-logo-item">ASTRA TECH</div>
            </div>
        </div>
    </div>
</section>

<!-- Minimalist Services Section (2 Main Pillars - Visual-First) -->
<section class="py-6 my-5" id="services">
    <div class="container">
        <div class="row justify-content-between align-items-end mb-5">
            <div class="col-lg-7">
                <span class="eyebrow-tag">{{ __('Manufacturing Solutions') }}</span>
                <h2 class="display-6 fw-bold text-dark mb-0">{{ __('Two Specialized Production Pillars.') }}</h2>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <p class="text-secondary small mb-0">
                    {{ __('High-capacity corporate reliability paired with dynamic fashion flexibility.') }}
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Pillar 1: Corporate & Uniform Solutions -->
            <div class="col-lg-6">
                <a href="{{ route('public.contact') }}?service=corporate" class="pillar-showcase-card">
                    <img src="https://images.unsplash.com/photo-1504917599217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85" alt="Corporate & Uniform Solutions" class="pillar-bg-img">
                    <div class="pillar-overlay">
                        <span class="pillar-tag">{{ __('Enterprise & Industrial') }}</span>
                        <h3 class="pillar-name">{{ __('Corporate Uniform Solutions') }}</h3>
                        <p class="pillar-summary">
                            {{ __('End-to-end customized uniforms, certified safety wearpacks (EN ISO 11612), hospital attire, and executive suiting.') }}
                        </p>
                        <div class="pillar-cta-link">
                            <span>{{ __('Explore B2B Solutions') }}</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Pillar 2: Brand & Clothing Line Manufacturing -->
            <div class="col-lg-6">
                <a href="{{ route('public.contact') }}?service=brand" class="pillar-showcase-card">
                    <img src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=1200&q=85" alt="Brand & Clothing Line Manufacturing" class="pillar-bg-img">
                    <div class="pillar-overlay">
                        <span class="pillar-tag">{{ __('OEM / ODM Apparel') }}</span>
                        <h3 class="pillar-name">{{ __('Brand & Clothing Line Manufacturing') }}</h3>
                        <p class="pillar-summary">
                            {{ __('Full-package manufacturing for fashion brands: heavyweight oversized tees, French Terry hoodies, and custom label finishes.') }}
                        </p>
                        <div class="pillar-cta-link">
                            <span>{{ __('Explore Brand Manufacturing') }}</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Minimalist Capacity & Key Figures Strip -->
<section class="py-5 bg-light-soft border-top border-bottom">
    <div class="container">
        <div class="row g-0">
            <div class="col-6 col-lg-3">
                <div class="minimal-stat-item">
                    <div class="minimal-stat-number">{{ $settings['capacity_monthly'] ?? '750.000' }}+</div>
                    <div class="minimal-stat-label">{{ __('Pcs Output / Month') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="minimal-stat-item">
                    <div class="minimal-stat-number">120+</div>
                    <div class="minimal-stat-label">{{ __('Automated Sewing Lines') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="minimal-stat-item">
                    <div class="minimal-stat-number">{{ $settings['experience_years'] ?? '18+' }}</div>
                    <div class="minimal-stat-label">{{ __('Years of Industry Heritage') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="minimal-stat-item">
                    <div class="minimal-stat-number">99.4%</div>
                    <div class="minimal-stat-label">{{ __('On-Time Delivery Rate') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visual Portfolio Showcase Preview -->
<section class="py-6 my-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div>
                <span class="eyebrow-tag">{{ __('Recent Productions') }}</span>
                <h2 class="display-6 fw-bold text-dark mb-0">{{ __('Production Showcase.') }}</h2>
            </div>
            <a href="{{ route('public.portfolio') }}" class="btn btn-minimal-outline mt-3 mt-md-0">
                {{ __('View All Works') }}
            </a>
        </div>

        <div class="row g-4">
            @forelse($portfolios->take(3) as $portfolio)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('public.portfolio') }}" class="portfolio-card-minimal">
                        <div class="portfolio-image-wrap">
                            <img src="{{ $portfolio->image_path ?: 'https://images.unsplash.com/photo-1504917599217-d4dc5ebe6122?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $portfolio->title }}">
                        </div>
                        <div class="portfolio-meta">
                            <div class="portfolio-cat">{{ $portfolio->category }}</div>
                            <div class="portfolio-title-text">{{ $portfolio->title }}</div>
                            <div class="portfolio-client-text">{{ $portfolio->client ?: __('Enterprise Client') }}</div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <p class="text-secondary">{{ __('Portfolio showcase coming soon.') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Clean High-End Action Banner -->
<section class="py-6 bg-dark text-white text-center position-relative overflow-hidden">
    <div class="container position-relative" style="z-index: 2;">
        <span class="eyebrow-tag text-white-50">{{ __('Collaborate with Texforge') }}</span>
        <h2 class="display-6 fw-bold text-white mb-3">{{ __('Ready to Discuss Your Production Specifications?') }}</h2>
        <p class="text-white-50 mx-auto mb-4" style="max-width: 540px; font-size: 1.05rem;">
            {{ __('Whether you require large-scale corporate workwear or full-package brand manufacturing, our commercial team is ready.') }}
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="{{ route('public.contact') }}" class="btn btn-minimal-white">
                {{ __('Request a Quote') }}
            </a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281288997700') }}?text=Hello%20Texforge,%20I%20would%20like%20to%20inquire%20about%20production" target="_blank" class="btn btn-minimal-outline-white">
                <i class="bi bi-whatsapp me-2"></i> {{ __('WhatsApp Consultation') }}
            </a>
        </div>
    </div>
</section>
@endsection
