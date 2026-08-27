@extends('adminlte::page')

@section('title', 'Manajemen Portofolio - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Portofolio &amp; Track Record Produksi</h1>
        <a href="{{ route('admin.portfolios.create') }}" class="btn btn-success">
            <i class="fas fa-plus-circle mr-1"></i> Tambah Item Portofolio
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
                <div class="col-md-4">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-tshirt mr-1"></i> Daftar Portofolio ({{ $portfolios->total() }})
                    </h3>
                </div>
                <div class="col-md-8">
                    <form action="{{ route('admin.portfolios.index') }}" method="GET" class="d-flex flex-wrap justify-content-md-end gap-2 mt-2 mt-md-0">
                        <select name="category" class="form-control form-control-sm mr-2" style="max-width: 220px;" onchange="this.form.submit()">
                            <option value="all">Semua Kategori Layanan</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <div class="input-group" style="max-width: 280px;">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari produk atau nama klien..." value="{{ $search }}">
                            <div class="input-group-append">
                                <button class="btn btn-sm btn-dark" type="submit">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                                @if($search || ($category && $category !== 'all'))
                                    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter">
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
                            <th style="width: 80px;" class="text-center">Foto</th>
                            <th>Nama Produk / Proyek</th>
                            <th>Kategori Layanan</th>
                            <th>Klien / Brand</th>
                            <th>Spesifikasi Teknis</th>
                            <th style="width: 240px;" class="text-center">Aksi Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($portfolios as $portfolio)
                            <tr>
                                <td class="text-center align-middle">
                                    <img src="{{ $portfolio->image_path ?: 'https://images.unsplash.com/photo-1504917599217-d4dc5ebe6122?auto=format&fit=crop&w=200&q=80' }}" alt="{{ $portfolio->title }}" class="img-thumbnail rounded" style="width: 65px; height: 50px; object-fit: cover;">
                                </td>
                                <td class="align-middle">
                                    <div class="font-weight-bold text-dark fs-6">{{ $portfolio->title }}</div>
                                </td>
                                <td class="align-middle">
                                    <span class="badge badge-secondary py-1 px-2">{{ $portfolio->category }}</span>
                                </td>
                                <td class="align-middle">
                                    <span class="font-weight-bold text-dark">{{ $portfolio->client ?: '-' }}</span>
                                </td>
                                <td class="align-middle">
                                    <small class="text-secondary">{{ Str::limit($portfolio->description, 80) ?: '-' }}</small>
                                </td>
                                <td class="text-center align-middle">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.portfolios.show', $portfolio) }}" class="btn btn-sm btn-info mr-1" title="Lihat Detail">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>
                                        <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-sm btn-primary mr-1" title="Edit Portofolio">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus portofolio \'{{ addslashes($portfolio->title) }}\'? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus Portofolio">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-tshirt fa-3x mb-3 text-secondary d-block"></i>
                                    <h6 class="font-weight-bold">Belum Ada Item Portofolio</h6>
                                    <p class="small text-muted mb-2">Tambahkan foto dan spesifikasi hasil produksi garmen tekstil Anda.</p>
                                    <a href="{{ route('admin.portfolios.create') }}" class="btn btn-sm btn-success">
                                        <i class="fas fa-plus mr-1"></i> Tambah Portofolio Sekarang
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($portfolios->hasPages())
            <div class="card-footer clearfix bg-light">
                <div class="float-right">
                    {{ $portfolios->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>
@stop
