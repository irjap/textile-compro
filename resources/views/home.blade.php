@extends('adminlte::page')

@section('title', 'Dashboard - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Dashboard Administrator</h1>
        <div>
            <a href="{{ route('public.home') }}" target="_blank" class="btn btn-sm btn-outline-dark">
                <i class="fas fa-external-link-alt mr-1"></i> Buka Website Publik
            </a>
        </div>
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

    <!-- Statistic Cards Row -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $settings['capacity_monthly'] ?? '750.000' }}</h3>
                    <p>Kapasitas Pcs / Bulan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-industry"></i>
                </div>
                <a href="{{ route('admin.settings.index') }}" class="small-box-footer">
                    Ubah Data <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $portfolioCount }}</h3>
                    <p>Item Portofolio Aktif</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tshirt"></i>
                </div>
                <a href="{{ route('admin.portfolios.index') }}" class="small-box-footer">
                    Kelola Portofolio <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $articleCount }}</h3>
                    <p>Artikel Wawasan Industri</p>
                </div>
                <div class="icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <a href="{{ route('admin.articles.index') }}" class="small-box-footer">
                    Kelola Artikel <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-dark">
                <div class="inner">
                    <h3>{{ $settings['experience_years'] ?? '18+' }} Thn</h3>
                    <p>Pengalaman Industri</p>
                </div>
                <div class="icon">
                    <i class="fas fa-award"></i>
                </div>
                <a href="{{ route('admin.settings.index') }}" class="small-box-footer">
                    Pengaturan Profil <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Data -->
    <div class="row">
        <!-- Recent Portfolios -->
        <div class="col-lg-6">
            <div class="card card-outline card-success shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-tshirt mr-1"></i> Portofolio Terbaru
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.portfolios.create') }}" class="btn btn-sm btn-success">
                            <i class="fas fa-plus mr-1"></i> Tambah Baru
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produk / Proyek</th>
                                    <th>Kategori</th>
                                    <th>Klien</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPortfolios as $portfolio)
                                    <tr>
                                        <td class="font-weight-bold">{{ $portfolio->title }}</td>
                                        <td><span class="badge badge-secondary">{{ $portfolio->category }}</span></td>
                                        <td>{{ $portfolio->client ?: '-' }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-xs btn-primary">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada portofolio.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <a href="{{ route('admin.portfolios.index') }}" class="text-muted small font-weight-bold">
                        Lihat Semua Portofolio &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Articles -->
        <div class="col-lg-6">
            <div class="card card-outline card-warning shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-newspaper mr-1"></i> Artikel &amp; Wawasan Terbaru
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-warning font-weight-bold">
                            <i class="fas fa-plus mr-1"></i> Tulis Artikel
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Judul Artikel</th>
                                    <th>Tanggal</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentArticles as $article)
                                    <tr>
                                        <td class="font-weight-bold">{{ Str::limit($article->title, 40) }}</td>
                                        <td><small class="text-muted">{{ $article->created_at->format('d M Y') }}</small></td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-xs btn-primary">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Belum ada artikel.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <a href="{{ route('admin.articles.index') }}" class="text-muted small font-weight-bold">
                        Lihat Semua Artikel &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
