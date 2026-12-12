@extends('layouts.site')

@section('title', 'Blog')
@section('heading', $title)

@section('content')

    <div class="toolbar">
        <form method="GET" action="{{ route('posts.index') }}" class="search-form">
            <label for="q" class="visually-hidden">Search posts</label>
            <input type="search" id="q" name="q" value="{{ $search }}" placeholder="Search by title or author...">
            <button type="submit" class="btn btn-small">Search</button>
            @if ($search !== '')
                <a class="btn btn-small btn-outline" href="{{ route('posts.index') }}">Clear</a>
            @endif
        </form>

        <a class="btn btn-small" href="{{ route('posts.create') }}">+ New Post</a>
    </div>

    <p class="meta">
        Showing {{ $posts->firstItem() ?? 0 }} to {{ $posts->lastItem() ?? 0 }}
        of {{ $posts->total() }} posts
    </p>

    <div class="grid">
        @forelse ($posts as $post)
            <article class="card">
                <h3>{{ $post->title }}</h3>
                <p class="meta">
                    By {{ $post->author }} ·
                    <span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                    · {{ $post->comments_count }} comment(s)
                </p>
                <p>{{ \Illuminate\Support\Str::limit($post->body, 90) }}</p>
                <div class="actions">
                    <a class="btn btn-small" href="{{ route('posts.show', $post) }}">Read</a>
                    <a class="btn btn-small btn-outline" href="{{ route('posts.edit', $post) }}">Edit</a>
                </div>
            </article>
        @empty
            <p>No posts found.</p>
        @endforelse
    </div>

    {{-- Pagination links (custom view styled with our own CSS) --}}
    {{ $posts->links('pagination.custom') }}
@endsection