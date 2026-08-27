@extends('adminlte::page')

@section('title', 'Detail Artikel - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Pratinjau Artikel</h1>
        <div>
            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-primary btn-sm mr-1">
                <i class="fas fa-edit mr-1"></i> Edit Artikel
            </a>
            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline mr-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini? Data yang dihapus tidak dapat dipulihkan.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </form>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-dark shadow-sm">
        <div class="card-body">
            @if($article->image)
                <div class="text-center mb-4">
                    <img src="{{ $article->image }}" alt="{{ $article->title }}" class="img-fluid rounded border shadow-sm" style="max-height: 420px; width: 100%; object-fit: cover;">
                </div>
            @endif

            <div class="d-flex align-items-center text-muted small mb-3">
                <span class="mr-3"><i class="far fa-calendar-alt mr-1"></i> {{ $article->created_at->format('d F Y') }}</span>
                <span><i class="fas fa-link mr-1"></i> Tautan Slug: <code>/articles/{{ $article->slug }}</code></span>
            </div>

            <h2 class="font-weight-bold text-dark mb-4">{{ $article->title }}</h2>

            <div class="article-body text-secondary" style="line-height: 1.9; font-size: 1.05rem;">
                {!! $article->content !!}
            </div>
        </div>
        <div class="card-footer bg-light d-flex justify-content-between">
            <a href="{{ route('public.articles.detail', $article->slug) }}" target="_blank" class="btn btn-outline-dark btn-sm">
                <i class="fas fa-external-link-alt mr-1"></i> Buka Tampilan Publik
            </a>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Artikel
            </a>
        </div>
    </div>
@stop
