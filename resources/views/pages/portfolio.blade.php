@extends('layouts.main')

@section('title', 'TEXFORGE - ' . __('Portfolio & Track Record.'))
@section('meta_description', __('A curated showcase of precision garment manufacturing for multinational enterprises and independent fashion labels.'))

@section('content')
<!-- Minimalist Header Banner -->
<section class="inner-hero-minimal">
    <div class="container">
        <span class="eyebrow-tag text-white-50">{{ __('Visual Archive') }}</span>
        <h1 class="inner-title mb-3">{{ __('Portfolio & Track Record.') }}</h1>
        <p class="inner-lead mb-0">
            {{ __('A curated showcase of precision garment manufacturing for multinational enterprises and independent fashion labels.') }}
        </p>
    </div>
</section>

<!-- Portfolio Gallery Grid -->
<section class="py-6 my-4">
    <div class="container">
        <!-- Category Filter Tabs -->
        <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 mb-5">
            <a href="{{ route('public.portfolio') }}" class="btn btn-sm {{ empty($category) || $category == 'all' ? 'btn-dark' : 'btn-outline-secondary' }} rounded-1 px-4 py-2 text-uppercase tracking-wide" style="font-size: 0.75rem; font-weight: 600;">
                {{ __('All Works') }} ({{ $portfolios->count() }})
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.portfolio', ['category' => $cat]) }}" class="btn btn-sm {{ $category == $cat ? 'btn-dark' : 'btn-outline-secondary' }} rounded-1 px-4 py-2 text-uppercase tracking-wide" style="font-size: 0.75rem; font-weight: 600;">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <!-- Minimalist Cards Grid -->
        <div class="row g-4">
            @forelse($portfolios as $item)
                <div class="col-lg-4 col-md-6 portfolio-item" data-category="{{ Str::slug($item->category) }}">
                    <div class="portfolio-card-minimal">
                        <div class="portfolio-image-wrap">
                            <img src="{{ $item->image_path ?: 'https://images.unsplash.com/photo-1504917599217-d4dc5ebe6122?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $item->title }}">
                        </div>
                        <div class="portfolio-meta">
                            <div class="portfolio-cat">{{ $item->category }}</div>
                            <h4 class="portfolio-title-text">{{ $item->title }}</h4>
                            <div class="portfolio-client-text">{{ $item->client ?: __('Enterprise Client') }}</div>
                            <p class="text-secondary small mt-2 mb-3">{{ Str::limit($item->description, 100) }}</p>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-dark rounded-1" data-bs-toggle="modal" data-bs-target="#modalPortfolio{{ $item->id }}">
                                    {{ __('View Specs') }}
                                </button>
                                <a href="{{ route('public.contact') }}?inquiry_item={{ urlencode($item->title) }}" class="btn btn-sm btn-dark rounded-1">
                                    {{ __('Request Sample') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detail -->
                    <div class="modal fade" id="modalPortfolio{{ $item->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $item->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content rounded-2 border-0 shadow">
                                <div class="modal-header bg-dark text-white border-0 py-3">
                                    <div>
                                        <span class="badge bg-secondary text-uppercase mb-1" style="font-size: 0.7rem;">{{ $item->category }}</span>
                                        <h5 class="modal-title fw-bold text-white" id="modalLabel{{ $item->id }}">{{ $item->title }}</h5>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <img src="{{ $item->image_path }}" alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover rounded-1" style="min-height: 260px;">
                                        </div>
                                        <div class="col-md-6 d-flex flex-column justify-content-between">
                                            <div>
                                                <div class="text-muted small text-uppercase fw-bold">{{ __('Client / Brand') }}</div>
                                                <div class="fs-5 fw-bold text-dark mb-3">{{ $item->client ?: __('Enterprise Client') }}</div>

                                                <div class="text-muted small text-uppercase fw-bold">{{ __('Specification Overview') }}</div>
                                                <p class="text-secondary small" style="line-height: 1.7;">{{ $item->description }}</p>
                                            </div>

                                            <div class="d-flex gap-2 pt-3 border-top">
                                                <a href="{{ route('public.contact') }}?inquiry_item={{ urlencode($item->title) }}" class="btn btn-dark rounded-1 flex-grow-1">
                                                    {{ __('Inquire Similar Spec') }}
                                                </a>
                                                <button type="button" class="btn btn-outline-secondary rounded-1" data-bs-dismiss="modal">{{ __('Close') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-secondary">{{ __('No items found in this category.') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
