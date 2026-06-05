@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Artikel Blog</h3>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">Buat Artikel Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Author</th>
                    <th>Tayang</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>{{ optional($post->category)->name }}</td>
                        <td>{{ optional($post->author)->name }}</td>
                        <td>{{ $post->published_at ? $post->published_at->format('d M Y') : '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.blogs.edit', $post->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.blogs.destroy', $post->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Hapus artikel ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $posts->links() }}
    </div>
</div>
@endsection
