@extends('layouts.app')

@section('title', 'New Post')
@section('heading', $title)

@section('content')
    <div class="card form-card">
        @include('posts._form', [
            'action' => route('posts.store'),
            'method' => 'POST',
            'button' => 'Create Post',
        ])
    </div>
@endsection