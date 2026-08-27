@extends('adminlte::page')

@section('title', 'Edit Portofolio - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Edit Item Portofolio</h1>
        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Portofolio
        </a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-edit mr-1"></i> Edit Portofolio: "{{ Str::limit($portfolio->title, 45) }}"
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-light border text-muted">Tanda <span class="text-danger">*</span> Wajib diisi</span>
                    </div>
                </div>

                <form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h5><i class="icon fas fa-ban"></i> Terdapat Kesalahan Input!</h5>
                                Mohon periksa kembali kolom yang bertanda merah di bawah.
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="title" class="font-weight-bold">
                                        Nama Produk / Proyek <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $portfolio->title) }}" required>
                                    @error('title')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="category" class="font-weight-bold">
                                        Kategori Layanan <span class="text-danger">*</span>
                                    </label>
                                    <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('category', $portfolio->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="client" class="font-weight-bold">
                                Nama Klien / Brand <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <input type="text" name="client" id="client" class="form-control @error('client') is-invalid @enderror" value="{{ old('client', $portfolio->client) }}">
                            @error('client')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Foto Produk Saat Ini</label>
                            @if($portfolio->image_path)
                                <div class="mb-2">
                                    <img src="{{ $portfolio->image_path }}" alt="{{ $portfolio->title }}" class="img-thumbnail rounded" style="max-height: 160px; object-fit: cover;">
                                </div>
                            @else
                                <p class="text-muted small">Belum ada foto yang diunggah.</p>
                            @endif

                            <label for="image" class="font-weight-bold mt-2">
                                Ganti Foto (Unggah File Baru) <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <div class="custom-file">
                                <input type="file" name="image" class="custom-file-input @error('image') is-invalid @enderror" id="image" accept="image/jpeg,image/png,image/jpg,image/webp">
                                <label class="custom-file-label" for="image">Pilih file foto baru jika ingin mengganti...</label>
                            </div>
                            @error('image')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="image_path" class="font-weight-bold">
                                Atau URL Foto Eksternal <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <input type="text" name="image_path" id="image_path" class="form-control @error('image_path') is-invalid @enderror" value="{{ old('image_path', $portfolio->image_path) }}">
                            @error('image_path')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description" class="font-weight-bold">
                                Spesifikasi Teknis &amp; Deskripsi <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description', $portfolio->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-between">
                        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan Portofolio
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.querySelector('.custom-file-input').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                var fileName = e.target.files[0].name;
                var nextSibling = e.target.nextElementSibling;
                nextSibling.innerText = fileName;
            }
        });
    </script>
@stop
