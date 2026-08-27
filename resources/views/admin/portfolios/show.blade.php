@extends('adminlte::page')

@section('title', 'Detail Portofolio - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Detail Portofolio Produksi</h1>
        <div>
            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-primary btn-sm mr-1">
                <i class="fas fa-edit mr-1"></i> Edit Portofolio
            </a>
            <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" class="d-inline mr-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus portofolio ini? Data yang dihapus tidak dapat dipulihkan.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </form>
            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-success shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-5 mb-3 mb-md-0">
                    @if($portfolio->image_path)
                        <img src="{{ $portfolio->image_path }}" alt="{{ $portfolio->title }}" class="img-fluid rounded shadow-sm w-100 border" style="max-height: 380px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded border" style="height: 250px;">
                            <span class="text-muted">Tidak ada foto terlampir</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <span class="badge badge-secondary text-uppercase py-1 px-2">{{ $portfolio->category }}</span>
                    </div>

                    <h2 class="font-weight-bold text-dark mb-3">{{ $portfolio->title }}</h2>

                    <div class="callout callout-info py-2 px-3 mb-3">
                        <h6 class="font-weight-bold mb-1 text-muted small text-uppercase">Klien / Brand Pemesan</h6>
                        <div class="font-weight-bold text-dark fs-5">{{ $portfolio->client ?: 'Enterprise / Confidential' }}</div>
                    </div>

                    <div class="card bg-light border-0 shadow-none">
                        <div class="card-body">
                            <h6 class="font-weight-bold text-uppercase small text-muted mb-2">Spesifikasi Teknis Manufaktur</h6>
                            <p class="mb-0 text-secondary" style="line-height: 1.8;">
                                {{ $portfolio->description ?: 'Belum ada rincian spesifikasi teknis yang ditambahkan.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light d-flex justify-content-between">
            <a href="{{ route('public.portfolio') }}" target="_blank" class="btn btn-outline-dark btn-sm">
                <i class="fas fa-external-link-alt mr-1"></i> Buka Halaman Portofolio Publik
            </a>
            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Portofolio
            </a>
        </div>
    </div>
@stop
