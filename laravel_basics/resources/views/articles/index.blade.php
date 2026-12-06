@extends('layouts.app')

@section('title', 'Articles')
@section('heading', $title)

@section('content')
    <p><a class="btn" href="{{ route('articles.create') }}">+ New Article</a></p>

    <div class="grid">
        @forelse ($articles as $article)
            <article class="card">
                <p class="meta">{{ $article->category->name }}</p>
                <h3>{{ $article->title }}</h3>
                <p class="meta">
                    By {{ $article->author }} ·
                    <span class="badge badge-{{ $article->status }}">{{ ucfirst($article->status) }}</span>
                </p>
                <p>{{ \Illuminate\Support\Str::limit($article->body, 90) }}</p>

                <div class="actions">
                    <a class="btn btn-small" href="{{ route('articles.show', $article) }}">View</a>
                    <a class="btn btn-small btn-outline" href="{{ route('articles.edit', $article) }}">Edit</a>
                </div>
            </article>
        @empty
            <p>No articles yet. <a href="{{ route('articles.create') }}">Create the first one</a>.</p>
        @endforelse
    </div>
@endsection