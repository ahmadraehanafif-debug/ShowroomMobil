@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Buat Artikel Baru</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Slug (opsional)</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">-- Tidak ada --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Konten</label>
            <textarea name="content" class="form-control" rows="8">{{ old('content') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Gambar Featured</label>
            <input type="file" name="featured_image" class="form-control">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="published" value="1" class="form-check-input" id="publishedCheck">
            <label class="form-check-label" for="publishedCheck">Terbitkan sekarang</label>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
