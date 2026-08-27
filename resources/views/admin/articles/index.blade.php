@extends('adminlte::page')

@section('title', 'Manajemen Artikel - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Artikel &amp; Wawasan Industri</h1>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-success">
            <i class="fas fa-plus-circle mr-1"></i> Tulis Artikel Baru
        </a>
    </div>
@stop

@section('content')
    <!-- Flash Notification Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <h5><i class="icon fas fa-check"></i> Sukses!</h5>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <h5><i class="icon fas fa-ban"></i> Terjadi Kesalahan!</h5>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline card-dark shadow-sm">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-newspaper mr-1"></i> Daftar Publikasi Artikel ({{ $articles->total() }})
                    </h3>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('admin.articles.index') }}" method="GET" class="d-flex justify-content-md-end mt-2 mt-md-0">
                        <div class="input-group" style="max-width: 320px;">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari judul atau isi artikel..." value="{{ $search }}">
                            <div class="input-group-append">
                                <button class="btn btn-sm btn-dark" type="submit">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                                @if($search)
                                    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Pencarian">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 80px;" class="text-center">Gambar</th>
                            <th>Judul &amp; Tautan Slug</th>
                            <th>Ringkasan Konten</th>
                            <th style="width: 140px;">Tanggal Rilis</th>
                            <th style="width: 240px;" class="text-center">Aksi Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($articles as $article)
                            <tr>
                                <td class="text-center align-middle">
                                    <img src="{{ $article->image ?: 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=200&q=80' }}" alt="{{ $article->title }}" class="img-thumbnail rounded" style="width: 65px; height: 50px; object-fit: cover;">
                                </td>
                                <td class="align-middle">
                                    <div class="font-weight-bold text-dark fs-6">{{ $article->title }}</div>
                                    <small class="text-muted"><i class="fas fa-link mr-1"></i>/articles/{{ $article->slug }}</small>
                                </td>
                                <td class="align-middle">
                                    <small class="text-secondary">{{ $article->excerpt }}</small>
                                </td>
                                <td class="align-middle">
                                    <span class="badge badge-light border text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i> {{ $article->created_at->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="text-center align-middle">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('public.articles.detail', $article->slug) }}" target="_blank" class="btn btn-sm btn-info mr-1" title="Lihat di Halaman Web">
                                            <i class="fas fa-eye mr-1"></i> Lihat
                                        </a>
                                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-primary mr-1" title="Edit Konten">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel \'{{ addslashes($article->title) }}\'? Data yang dihapus tidak dapat dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus Artikel">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-newspaper fa-3x mb-3 text-secondary d-block"></i>
                                    <h6 class="font-weight-bold">Belum Ada Artikel</h6>
                                    <p class="small text-muted mb-2">Mulai publikasikan artikel wawasan tekstil baru untuk website.</p>
                                    <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus mr-1"></i> Tulis Artikel Sekarang
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($articles->hasPages())
            <div class="card-footer clearfix bg-light">
                <div class="float-right">
                    {{ $articles->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>
@stop
