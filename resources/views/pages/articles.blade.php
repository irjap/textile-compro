@extends('layouts.main')

@section('title', 'Insights & Textile Knowledge - TEXFORGE')
@section('meta_description', 'Technical articles, K3 safety standards, and apparel manufacturing guides from the Texforge R&D team.')

@section('content')
<!-- Minimalist Header Banner -->
<section class="inner-hero-minimal">
    <div class="container">
        <span class="eyebrow-tag text-white-50">Technical Publications</span>
        <h1 class="inner-title mb-3">Insights &amp; Industry Guides.</h1>
        <p class="inner-lead mb-0">
            Expert analysis on fabric performance, safety certifications, and garment manufacturing strategies.
        </p>
    </div>
</section>

<!-- Articles Grid -->
<section class="py-6 my-4">
    <div class="container">
        <div class="row g-4">
            @forelse($articles as $article)
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-card-minimal">
                        <div class="portfolio-image-wrap" style="height: 240px;">
                            <img src="{{ $article->image ?: 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $article->title }}">
                        </div>
                        <div class="portfolio-meta">
                            <div class="portfolio-cat">{{ $article->created_at->format('d M Y') }}</div>
                            <h4 class="portfolio-title-text">
                                <a href="{{ route('public.articles.detail', $article->slug) }}" class="text-dark text-decoration-none">
                                    {{ $article->title }}
                                </a>
                            </h4>
                            <p class="text-secondary small mt-2 mb-3">{{ $article->excerpt }}</p>
                            <a href="{{ route('public.articles.detail', $article->slug) }}" class="btn btn-sm btn-outline-dark rounded-1">
                                Read Publication &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-secondary">Publications coming soon.</p>
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
