@extends('layouts.app')

@section('title', 'Blog Showroom Mobil')
@section('meta_description', 'Blog otomotif - Artikel, tips, dan berita terbaru tentang mobil Indonesia')

@section('content')
<div class="container my-5">
    <h1 class="section-title">Blog Showroom Mobil</h1>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Kategori</h5>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('blog.index') }}" class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                            Semua Artikel <span class="float-end text-muted">({{ $allCount ?? $posts->total() }})</span>
                        </a>
                        @foreach($categories as $category)
                            <a href="{{ route('blog.index', ['category' => $category->slug]) }}" class="list-group-item list-group-item-action {{ request('category') == $category->slug ? 'active' : '' }}">
                                {{ $category->name }} <span class="float-end text-muted">({{ $category->blog_posts_count }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="mb-4">
                <form method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari artikel..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>
            </div>

            @forelse($posts as $post)
                <div class="card mb-4">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <div style="height: 200px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999;">
                                <i class="fas fa-newspaper fa-3x"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">{{ $post->title }}</h5>
                                <p class="text-muted small">
                                    <i class="fas fa-calendar"></i> {{ $post->published_at->format('d M Y') }} |
                                    <i class="fas fa-eye"></i> {{ $post->views }} views |
                                    <span class="badge bg-secondary">{{ $post->category->name }}</span>
                                </p>
                                <p class="card-text">{{ substr(strip_tags($post->content), 0, 150) }}...</p>
                                <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    <div style="font-size:48px; color:#ddd;"><i class="fas fa-newspaper"></i></div>
                    <h5 class="mt-3">Tidak ada artikel yang ditemukan</h5>
                    <p class="mb-0">Coba ubah kata kunci pencarian atau lihat kategori lain.</p>
                </div>
            @endforelse

            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection
