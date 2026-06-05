@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->meta_description ?? substr(strip_tags($post->content), 0, 160))

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li class="breadcrumb-item active">{{ $post->title }}</li>
                </ol>
            </nav>

            <article>
                <header class="mb-4">
                    <h1>{{ $post->title }}</h1>
                    <p class="text-muted">
                        <i class="fas fa-calendar"></i> {{ optional($post->published_at)->format('d F Y') }} |
                        <i class="fas fa-user"></i> {{ optional($post->author)->name ?? 'Admin' }} |
                        <i class="fas fa-eye"></i> {{ $post->views }} pembaca |
                        <span class="badge bg-secondary">{{ $post->category->name }}</span>
                    </p>
                </header>

                <div style="height: 300px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999; margin-bottom: 30px; border-radius: 0.5rem;">
                    <i class="fas fa-newspaper fa-5x"></i>
                </div>

                <div class="article-content">
                    {!! nl2br($post->content) !!}
                </div>
            </article>

            <hr class="my-5">

            <!-- Related Posts -->
            @if($relatedPosts->isNotEmpty())
                <section class="mt-5">
                    <h3 class="mb-4">Artikel Terkait</h3>
                    <div class="row g-4">
                        @foreach($relatedPosts as $related)
                            <div class="col-md-6">
                                <div class="card">
                                    <div style="height: 200px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999;">
                                        <i class="fas fa-newspaper fa-2x"></i>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $related->title }}</h5>
                                        <p class="small text-muted mb-2">{{ $related->published_at->format('d M Y') }}</p>
                                        <p class="card-text">{{ substr(strip_tags($related->content), 0, 100) }}...</p>
                                        <a href="{{ route('blog.show', $related->slug) }}" class="btn btn-sm btn-outline-primary">Baca</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</div>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ $post->title }}",
  "description": "{{ $post->meta_description ?? substr(strip_tags($post->content), 0, 160) }}",
  "datePublished": "{{ $post->published_at->toIso8601String() }}",
  "author": {
    "@type": "Person",
    "name": "{{ optional($post->author)->name ?? 'Admin' }}"
  }
}
</script>
@endsection
