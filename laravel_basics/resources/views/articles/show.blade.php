@extends('layouts.app')

@section('title', $article->title)
@section('heading', $title)

@section('content')
    <div class="card">
        <p class="meta">
            {{ $article->category->name }} · By {{ $article->author }} ·
            <span class="badge badge-{{ $article->status }}">{{ ucfirst($article->status) }}</span>
        </p>
        <p class="article-body">{{ $article->body }}</p>
        <p class="meta">Created {{ $article->created_at->format('d M Y') }}</p>

        <div class="actions">
            <a class="btn btn-small" href="{{ route('articles.edit', $article) }}">Edit</a>

            {{-- HTML forms only support GET and POST, so @method('DELETE') fakes the DELETE verb --}}
            <form method="POST" action="{{ route('articles.destroy', $article) }}"
                  onsubmit="return confirm('Delete this article?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-small btn-danger">Delete</button>
            </form>

            <a class="btn btn-small btn-outline" href="{{ route('articles.index') }}">Back</a>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h2>More in {{ $article->category->name }}</h2>
        <div class="grid">
            @foreach ($related as $item)
                <article class="card">
                    <h3>{{ $item->title }}</h3>
                    <a class="btn btn-small" href="{{ route('articles.show', $item) }}">Read</a>
                </article>
            @endforeach
        </div>
    @endif
@endsection