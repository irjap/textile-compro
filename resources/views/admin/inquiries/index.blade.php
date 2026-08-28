@extends('adminlte::page')

@section('title', 'Manajemen Inquiries / Penawaran - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Permintaan Penawaran (Inquiries)</h1>
        <div>
            <a href="{{ route('public.contact') }}" target="_blank" class="btn btn-outline-dark btn-sm">
                <i class="fas fa-external-link-alt mr-1"></i> Buka Form Publik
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

    <!-- Status Metric Filters -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="btn-group flex-wrap shadow-sm">
                <a href="{{ route('admin.inquiries.index') }}" class="btn {{ !$status || $status == 'all' ? 'btn-dark' : 'btn-outline-dark' }} font-weight-bold">
                    Semua Inquiries <span class="badge badge-light ml-1">{{ $counts['all'] }}</span>
                </a>
                <a href="{{ route('admin.inquiries.index', ['status' => 'pending']) }}" class="btn {{ $status == 'pending' ? 'btn-warning font-weight-bold text-dark' : 'btn-outline-warning text-dark' }}">
                    <i class="fas fa-clock mr-1"></i> Menunggu Review <span class="badge badge-warning ml-1">{{ $counts['pending'] }}</span>
                </a>
                <a href="{{ route('admin.inquiries.index', ['status' => 'reviewed']) }}" class="btn {{ $status == 'reviewed' ? 'btn-info font-weight-bold' : 'btn-outline-info' }}">
                    <i class="fas fa-search mr-1"></i> Sedang Ditinjau <span class="badge badge-info ml-1">{{ $counts['reviewed'] }}</span>
                </a>
                <a href="{{ route('admin.inquiries.index', ['status' => 'contacted']) }}" class="btn {{ $status == 'contacted' ? 'btn-primary font-weight-bold' : 'btn-outline-primary' }}">
                    <i class="fas fa-phone-alt mr-1"></i> Sudah Dihubungi <span class="badge badge-primary ml-1">{{ $counts['contacted'] }}</span>
                </a>
                <a href="{{ route('admin.inquiries.index', ['status' => 'completed']) }}" class="btn {{ $status == 'completed' ? 'btn-success font-weight-bold' : 'btn-outline-success' }}">
                    <i class="fas fa-check-circle mr-1"></i> Selesai / Deal <span class="badge badge-success ml-1">{{ $counts['completed'] }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="card card-outline card-dark shadow-sm">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-envelope-open-text mr-1"></i> Daftar Permintaan Penawaran ({{ $inquiries->total() }})
                    </h3>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('admin.inquiries.index') }}" method="GET" class="d-flex justify-content-md-end mt-2 mt-md-0">
                        @if($status && $status !== 'all')
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <div class="input-group" style="max-width: 320px;">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, email, perusahaan..." value="{{ $search }}">
                            <div class="input-group-append">
                                <button class="btn btn-sm btn-dark" type="submit">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                                @if($search || ($status && $status !== 'all'))
                                    <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter">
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
                            <th style="width: 60px;" class="text-center">#</th>
                            <th>Pemohon &amp; Perusahaan</th>
                            <th>Kontak Komersial</th>
                            <th>Kategori Kebutuhan</th>
                            <th style="width: 140px;" class="text-center">Status</th>
                            <th style="width: 130px;">Waktu Masuk</th>
                            <th style="width: 210px;" class="text-center">Aksi Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inquiries as $inquiry)
                            <tr>
                                <td class="text-center align-middle font-weight-bold text-muted">
                                    {{ $loop->iteration + ($inquiries->currentPage() - 1) * $inquiries->perPage() }}
                                </td>
                                <td class="align-middle">
                                    <div class="font-weight-bold text-dark fs-6">{{ $inquiry->name }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-building mr-1"></i> {{ $inquiry->company_name ?: 'Perorangan / Brand Baru' }}
                                    </small>
                                </td>
                                <td class="align-middle">
                                    <div><i class="fas fa-envelope text-secondary mr-1"></i> <a href="mailto:{{ $inquiry->email }}" class="text-dark">{{ $inquiry->email }}</a></div>
                                    <small class="text-muted"><i class="fas fa-phone text-secondary mr-1"></i> {{ $inquiry->phone }}</small>
                                </td>
                                <td class="align-middle">
                                    <span class="badge badge-light border text-dark font-weight-bold px-2 py-1">
                                        {{ $inquiry->order_category }}
                                    </span>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="badge {{ $inquiry->status_badge_class }} py-1 px-2 font-weight-bold">
                                        {{ $inquiry->status_label }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <small class="text-muted">
                                        <i class="far fa-clock mr-1"></i> {{ $inquiry->created_at->diffForHumans() }}
                                    </small>
                                </td>
                                <td class="text-center align-middle">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="btn btn-sm btn-info mr-1" title="Lihat Detail &amp; Update Status">
                                            <i class="fas fa-eye mr-1"></i> Detail &amp; Status
                                        </a>
                                        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus permintaan penawaran dari \'{{ addslashes($inquiry->name) }}\'?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus Inquiry">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 text-secondary d-block"></i>
                                    <h6 class="font-weight-bold">Belum Ada Permintaan Penawaran</h6>
                                    <p class="small text-muted mb-0">Setiap formulir RFQ yang dikirim melalui website publik akan masuk dan tercatat di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($inquiries->hasPages())
            <div class="card-footer clearfix bg-light">
                <div class="float-right">
                    {{ $inquiries->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>
@stop
