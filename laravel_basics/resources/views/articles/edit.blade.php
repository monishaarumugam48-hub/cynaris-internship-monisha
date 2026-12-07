@extends('layouts.app')

@section('title', 'Edit Article')
@section('heading', $title)

@section('content')
    <div class="card form-card">
        @include('articles._form', [
            'action' => route('articles.update', $article),
            'method' => 'PUT',
            'button' => 'Update Article',
        ])
    </div>
@endsection