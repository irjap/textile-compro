@extends('layouts.main')

@section('title', $article->title . ' - TEXFORGE Insights')
@section('meta_description', Str::limit(strip_tags($article->content), 150))

@section('content')
<!-- Minimalist Header Banner -->
<section class="inner-hero-minimal">
    <div class="container">
        <span class="eyebrow-tag text-white-50">Technical Publication</span>
        <h1 class="inner-title mb-3" style="max-width: 920px;">{{ $article->title }}</h1>
        <div class="d-flex align-items-center gap-3 text-secondary small">
            <span>{{ $article->created_at->format('d F Y') }}</span>
            <span>&bull;</span>
            <span>Texforge Textile R&amp;D</span>
            <span>&bull;</span>
            <span>Technical Review</span>
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="py-6 my-4">
    <div class="container">
        <div class="row g-5 justify-content-center">
            <div class="col-lg-8">
                <article class="bg-white">
                    @if($article->image)
                        <div class="rounded-1 overflow-hidden mb-5" style="max-height: 480px;">
                            <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-100 h-100 object-fit-cover">
                        </div>
                    @endif

                    <div class="article-content fs-6 text-secondary" style="line-height: 1.9;">
                        {!! $article->content !!}
                    </div>

                    <div class="pt-4 border-top mt-5 d-flex justify-content-between align-items-center">
                        <a href="{{ route('public.articles') }}" class="btn btn-sm btn-outline-dark rounded-1">
                            &larr; Back to All Insights
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank" class="btn btn-sm btn-dark rounded-1">
                            Share via WhatsApp
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
