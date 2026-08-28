@extends('adminlte::page')

@section('title', 'Detail Permintaan Penawaran - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark font-weight-bold d-inline-block mr-2">Detail Permintaan Penawaran</h1>
            <span class="badge {{ $inquiry->status_badge_class }} py-1 px-2 font-weight-bold align-middle fs-6">
                {{ $inquiry->status_label }}
            </span>
        </div>
        <div>
            <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Inquiries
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

    <div class="row">
        <!-- Main Details -->
        <div class="col-lg-8">
            <!-- Spesifikasi Kebutuhan Card -->
            <div class="card card-outline card-dark shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-file-alt mr-1"></i> Spesifikasi &amp; Permintaan Penawaran
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-light border text-muted">
                            <i class="far fa-calendar-alt mr-1"></i> {{ $inquiry->created_at->format('d F Y, H:i') }} WIB
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="text-uppercase small text-muted font-weight-bold">Kategori Layanan / Produk:</label>
                        <div class="h5 font-weight-bold text-dark mb-0">
                            <span class="badge badge-secondary py-2 px-3">{{ $inquiry->order_category }}</span>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="text-uppercase small text-muted font-weight-bold">Isi Pesan / Rincian Kebutuhan Manufaktur:</label>
                        <div class="p-3 bg-light rounded border text-dark" style="line-height: 1.8; white-space: pre-wrap; font-size: 1.05rem;">{{ $inquiry->message }}</div>
                    </div>
                </div>
            </div>

            <!-- Profil Pemohon Card -->
            <div class="card card-outline card-info shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-user-tie mr-1"></i> Profil Pemohon &amp; Entitas Perusahaan
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase font-weight-bold">Nama Lengkap PIC</label>
                            <div class="font-weight-bold text-dark fs-5">{{ $inquiry->name }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase font-weight-bold">Nama Perusahaan / Brand</label>
                            <div class="font-weight-bold text-dark fs-5">
                                {{ $inquiry->company_name ?: 'Perorangan / Brand Baru' }}
                            </div>
                        </div>
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="text-muted small text-uppercase font-weight-bold">Alamat Email</label>
                            <div>
                                <a href="mailto:{{ $inquiry->email }}" class="text-dark font-weight-bold">
                                    <i class="fas fa-envelope mr-1 text-info"></i> {{ $inquiry->email }}
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small text-uppercase font-weight-bold">Nomor Telepon / WhatsApp</label>
                            <div>
                                <a href="tel:{{ $inquiry->phone }}" class="text-dark font-weight-bold">
                                    <i class="fas fa-phone-alt mr-1 text-success"></i> {{ $inquiry->phone }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Status Management & Quick Actions -->
        <div class="col-lg-4">
            <!-- Update Status Card -->
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-tasks mr-1"></i> Pembaruan Status Progres
                    </h3>
                </div>
                <form action="{{ route('admin.inquiries.update-status', $inquiry) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="card-body">
                        <div class="form-group">
                            <label for="status" class="font-weight-bold">Pilih Status Penawaran:</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="pending" {{ $inquiry->status == 'pending' ? 'selected' : '' }}>
                                    🟡 Menunggu Review (Pending)
                                </option>
                                <option value="reviewed" {{ $inquiry->status == 'reviewed' ? 'selected' : '' }}>
                                    🔵 Sedang Ditinjau (Reviewed)
                                </option>
                                <option value="contacted" {{ $inquiry->status == 'contacted' ? 'selected' : '' }}>
                                    🟣 Sudah Dihubungi Tim Sales (Contacted)
                                </option>
                                <option value="completed" {{ $inquiry->status == 'completed' ? 'selected' : '' }}>
                                    🟢 Selesai / Deal Produksi (Completed)
                                </option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="form-text text-muted">Perubahan status memudahkan pemantauan tahapan prospek komersial.</small>
                        </div>

                        <button type="submit" class="btn btn-primary font-weight-bold btn-block">
                            <i class="fas fa-save mr-1"></i> Simpan Pembaruan Status
                        </button>
                    </div>
                </form>
            </div>

            <!-- Follow-up Quick Actions -->
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $inquiry->phone);
                if (str_starts_with($cleanPhone, '0')) {
                    $cleanPhone = '62' . substr($cleanPhone, 1);
                }
                $waMessage = rawurlencode("Halo Bapak/Ibu {$inquiry->name} ({$inquiry->company_name}), kami dari Tim Komersial TEXFORGE Tekstil ingin menindaklanjuti permintaan penawaran ({$inquiry->order_category}) yang Anda kirimkan melalui website kami.");
            @endphp
            <div class="card card-outline card-success shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-comments mr-1"></i> Tindak Lanjut Cepat (Follow-up)
                    </h3>
                </div>
                <div class="card-body">
                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMessage }}" target="_blank" class="btn btn-success btn-block mb-2 font-weight-bold">
                        <i class="fab fa-whatsapp mr-1"></i> Chat WhatsApp Klien
                    </a>
                    <a href="mailto:{{ $inquiry->email }}?subject=Penawaran%20Manufaktur%20Texforge%20-%20{{ rawurlencode($inquiry->order_category) }}" class="btn btn-outline-dark btn-block">
                        <i class="fas fa-envelope mr-1"></i> Kirim Penawaran via Email
                    </a>
                </div>
            </div>

            <!-- Delete Inquiry Card -->
            <div class="card card-outline card-danger shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-danger">
                        <i class="fas fa-trash-alt mr-1"></i> Hapus Data
                    </h3>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Hapus catatan permintaan penawaran ini jika merupakan spam atau data duplikat.</p>
                    <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data inquiry dari \'{{ addslashes($inquiry->name) }}\'? Tindakan ini tidak dapat dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block font-weight-bold">
                            <i class="fas fa-trash mr-1"></i> Hapus Permintaan Ini
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
