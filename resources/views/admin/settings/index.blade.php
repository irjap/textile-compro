@extends('adminlte::page')

@section('title', 'Pengaturan Profil Perusahaan - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Pengaturan Profil &amp; Teks Website</h1>
        <a href="{{ route('public.home') }}" target="_blank" class="btn btn-outline-dark btn-sm">
            <i class="fas fa-external-link-alt mr-1"></i> Pratinjau Website Publik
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <h5><i class="icon fas fa-ban"></i> Terdapat Kesalahan Input Pengaturan!</h5>
            Mohon periksa kembali kolom formulir di bawah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <!-- Left Column: Identitas & Kontak -->
            <div class="col-lg-6">
                <!-- Identitas Perusahaan -->
                <div class="card card-outline card-dark shadow-sm mb-4">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-building mr-1"></i> Identitas Perusahaan &amp; Brand
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-light border text-muted"><span class="text-danger">*</span> Wajib diisi</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="company_name" class="font-weight-bold">
                                Nama Legal Perusahaan <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="company_name" id="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $settings['company_name'] ?? 'PT TEXFORGE INDUSTRI TEKSTIL') }}" required>
                            @error('company_name')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="form-text text-muted">Ditampilkan pada footer hak cipta dan dokumen resmi.</small>
                        </div>

                        <div class="form-group">
                            <label for="brand_name" class="font-weight-bold">
                                Nama Brand / Singkatan <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="brand_name" id="brand_name" class="form-control @error('brand_name') is-invalid @enderror" value="{{ old('brand_name', $settings['brand_name'] ?? 'TEXFORGE') }}" required>
                            @error('brand_name')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="form-text text-muted">Ditampilkan pada logo navbar dan tajuk brand.</small>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="capacity_monthly" class="font-weight-bold">
                                        Kapasitas Output/Bulan <span class="text-muted small font-weight-normal">(Opsional)</span>
                                    </label>
                                    <input type="text" name="capacity_monthly" id="capacity_monthly" class="form-control @error('capacity_monthly') is-invalid @enderror" value="{{ old('capacity_monthly', $settings['capacity_monthly'] ?? '750.000') }}" placeholder="750.000">
                                    @error('capacity_monthly')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text text-muted">Tampil di angka statistik beranda.</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="experience_years" class="font-weight-bold">
                                        Pengalaman Industri <span class="text-muted small font-weight-normal">(Opsional)</span>
                                    </label>
                                    <input type="text" name="experience_years" id="experience_years" class="form-control @error('experience_years') is-invalid @enderror" value="{{ old('experience_years', $settings['experience_years'] ?? '18+') }}" placeholder="18+">
                                    @error('experience_years')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text text-muted">Contoh: 18+</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kontak & Operasional Pabrik -->
                <div class="card card-outline card-secondary shadow-sm mb-4">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-map-marker-alt mr-1"></i> Kontak &amp; Operasional Pabrik
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="font-weight-bold">
                                        Email Komersial <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $settings['email'] ?? 'commercial@texforge.co.id') }}" required>
                                    @error('email')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone" class="font-weight-bold">
                                        Telepon Kantor <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $settings['phone'] ?? '+62 21 8989 7700') }}" required>
                                    @error('phone')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="whatsapp" class="font-weight-bold">
                                        Nomor WhatsApp Resmi <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="whatsapp" id="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp', $settings['whatsapp'] ?? '6281288997700') }}" required>
                                    @error('whatsapp')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text text-muted">Gunakan format internasional (contoh: 6281288997700).</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="operational_hours" class="font-weight-bold">
                                        Jam Operasional <span class="text-muted small font-weight-normal">(Opsional)</span>
                                    </label>
                                    <input type="text" name="operational_hours" id="operational_hours" class="form-control @error('operational_hours') is-invalid @enderror" value="{{ old('operational_hours', $settings['operational_hours'] ?? 'Monday - Friday: 08:00 - 17:00 WIB') }}">
                                    @error('operational_hours')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label for="address" class="font-weight-bold">
                                Alamat Pabrik &amp; Kantor <span class="text-danger">*</span>
                            </label>
                            <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address', $settings['address'] ?? 'Kawasan Industri Jababeka V, Blok C-12 No. 88, Cikarang, Jawa Barat 17530, Indonesia') }}</textarea>
                            @error('address')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Profil, Visi, Misi -->
            <div class="col-lg-6">
                <div class="card card-outline card-primary shadow-sm mb-4">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-bullseye mr-1"></i> Visi, Misi &amp; Narasi Profil Pabrik
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="about_company" class="font-weight-bold">
                                Narasi Ringkasan Perusahaan (Halaman Tentang Kami) <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <textarea name="about_company" id="about_company" class="form-control @error('about_company') is-invalid @enderror" rows="5">{{ old('about_company', $settings['about_company'] ?? 'PT Texforge Industri Tekstil adalah pabrik manufaktur garmen terintegrasi yang beroperasi sejak 2008. Kami menggabungkan teknologi mesin potong otomatis CNC, lini jahit high-speed, serta laboratorium pengujian bahan in-house untuk memastikan setiap helai pakaian memiliki daya tahan maksimal dan presisi jahitan standar internasional.') }}</textarea>
                            @error('about_company')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="vision" class="font-weight-bold">
                                Pernyataan Visi Perusahaan <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <textarea name="vision" id="vision" class="form-control @error('vision') is-invalid @enderror" rows="4">{{ old('vision', $settings['vision'] ?? 'Menjadi pusat manufaktur tekstil dan garmen terdepan di Asia Tenggara yang memadukan keunggulan teknik industri, inovasi keberlanjutan (eco-textile), dan fleksibilitas produksi untuk mendukung pertumbuhan korporasi dan brand lokal.') }}</textarea>
                            @error('vision')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="mission" class="font-weight-bold">
                                Pernyataan Misi Perusahaan <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <textarea name="mission" id="mission" class="form-control @error('mission') is-invalid @enderror" rows="4">{{ old('mission', $settings['mission'] ?? 'Menyediakan solusi seragam kerja bersertifikasi keselamatan K3, layanan maklon garmen full-package untuk fashion brand, serta menjaga kepatuhan etika rantai pasok dan ramah lingkungan.') }}</textarea>
                            @error('mission')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 bg-transparent">
                    <button type="submit" class="btn btn-primary btn-lg font-weight-bold w-100 py-3 shadow">
                        <i class="fas fa-save mr-2"></i> Simpan Seluruh Pengaturan Website
                    </button>
                </div>
            </div>
        </div>
    </form>
@stop
