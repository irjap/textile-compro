@extends('adminlte::page')

@section('title', 'Edit Artikel - TEXFORGE Admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 text-dark font-weight-bold">Edit Artikel</h1>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Artikel
        </a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-edit mr-1"></i> Edit Artikel: "{{ Str::limit($article->title, 45) }}"
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-light border text-muted">Tanda <span class="text-danger">*</span> Wajib diisi</span>
                    </div>
                </div>

                <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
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

                        <div class="form-group">
                            <label for="title" class="font-weight-bold">
                                Judul Artikel <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}" required>
                            @error('title')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="slug" class="font-weight-bold">
                                Slug URL <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text small text-muted">/articles/</span>
                                </div>
                                <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $article->slug) }}">
                            </div>
                            @error('slug')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Gambar Sampul Saat Ini</label>
                            @if($article->image)
                                <div class="mb-2">
                                    <img src="{{ $article->image }}" alt="{{ $article->title }}" class="img-thumbnail rounded" style="max-height: 160px; object-fit: cover;">
                                </div>
                            @else
                                <p class="text-muted small">Belum ada gambar yang diunggah.</p>
                            @endif

                            <label for="image" class="font-weight-bold mt-2">
                                Ganti Gambar Sampul <span class="text-muted small font-weight-normal">(Opsional)</span>
                            </label>
                            <div class="custom-file">
                                <input type="file" name="image" class="custom-file-input @error('image') is-invalid @enderror" id="image" accept="image/jpeg,image/png,image/jpg,image/webp">
                                <label class="custom-file-label" for="image">Pilih gambar baru jika ingin mengganti...</label>
                            </div>
                            @error('image')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="form-text text-muted">Kosongkan jika ingin tetap menggunakan gambar saat ini.</small>
                        </div>

                        <div class="form-group">
                            <label for="content" class="font-weight-bold">
                                Isi Konten Artikel <span class="text-danger">*</span>
                            </label>
                            <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="12" required>{{ old('content', $article->content) }}</textarea>
                            @error('content')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-between">
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan Artikel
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
