@extends('layouts.app')

@section('title', 'Database Integration')
@section('heading', $title)

@section('content')

    <div class="grid">
        <div class="card"><h3>{{ $stats['posts'] }}</h3><p>Posts</p></div>
        <div class="card"><h3>{{ $stats['comments'] }}</h3><p>Comments</p></div>
        <div class="card"><h3>{{ $stats['published'] }} / {{ $stats['drafts'] }}</h3><p>Published / Drafts</p></div>
    </div>

    <h2>1. where() + orderBy(): top 5 published posts by views</h2>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Title</th><th>Author</th><th>Views</th></tr></thead>
            <tbody>
                @foreach ($topPublished as $post)
                    <tr><td>{{ $post->title }}</td><td>{{ $post->author }}</td><td>{{ $post->views }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2>2. with('comments'): latest 5 posts and their comments</h2>
    <div class="grid">
        @foreach ($latestWithComments as $post)
            <article class="card">
                <h3>{{ $post->title }}</h3>
                <p class="meta">{{ $post->comments->count() }} comment(s)</p>
                <ul class="plain-list">
                    @foreach ($post->comments->take(2) as $comment)
                        <li>{{ $comment->name }}: {{ \Illuminate\Support\Str::limit($comment->body, 50) }}</li>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </div>

    <h2>3. withCount(): most commented posts</h2>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Title</th><th>Comments</th></tr></thead>
            <tbody>
                @foreach ($mostCommented as $post)
                    <tr><td>{{ $post->title }}</td><td>{{ $post->comments_count }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2>4. belongsTo: approved comments with their post</h2>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Comment</th><th>By</th><th>On post</th></tr></thead>
            <tbody>
                @foreach ($approvedComments as $comment)
                    <tr>
                        <td>{{ \Illuminate\Support\Str::limit($comment->body, 45) }}</td>
                        <td>{{ $comment->name }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($comment->post->title, 35) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2>5. The N+1 problem</h2>
    <div class="card">
        <p>Reading the comments of 5 posts:</p>
        <ul class="plain-list">
            <li><strong>Lazy loading:</strong> {{ $lazyQueries }} queries (1 for posts + 1 per post)</li>
            <li><strong>Eager loading with():</strong> {{ $eagerQueries }} queries (1 for posts + 1 for all comments)</li>
        </ul>
        <p class="meta">With 100 posts, lazy loading would run 101 queries and eager loading still only 2.</p>
    </div>

@endsection