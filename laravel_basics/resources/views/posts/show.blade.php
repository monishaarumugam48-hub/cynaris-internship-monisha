@extends('layouts.app')

@section('title', $post->title)
@section('heading', $title)

@section('content')
    <div class="card">
        <p class="meta">
            By {{ $post->author }} ·
            <span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
            · {{ $post->created_at->format('d M Y') }}
        </p>

        <p class="article-body">{{ $post->body }}</p>

        <div class="actions">
            <a class="btn btn-small" href="{{ route('posts.edit', $post) }}">Edit</a>

            <form method="POST" action="{{ route('posts.destroy', $post) }}"
                  onsubmit="return confirm('Delete this post and its comments?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-small btn-danger">Delete</button>
            </form>

            <a class="btn btn-small btn-outline" href="{{ route('posts.index') }}">Back</a>
        </div>
    </div>

    <h2>Comments ({{ $post->comments->count() }})</h2>
    @forelse ($post->comments as $comment)
        <div class="card">
            <p class="meta">{{ $comment->name }} · {{ $comment->created_at->diffForHumans() }}</p>
            <p>{{ $comment->body }}</p>
        </div>
    @empty
        <p>No approved comments yet.</p>
    @endforelse
@endsection