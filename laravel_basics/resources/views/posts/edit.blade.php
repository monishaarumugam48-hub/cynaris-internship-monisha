@extends('layouts.app')

@section('title', 'Edit Post')
@section('heading', $title)

@section('content')
    <div class="card form-card">
        @include('posts._form', [
            'action' => route('posts.update', $post),
            'method' => 'PUT',
            'button' => 'Update Post',
        ])
    </div>
@endsection