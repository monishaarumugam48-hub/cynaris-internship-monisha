@extends('layouts.app')

@section('title', 'New Article')
@section('heading', $title)

@section('content')
    <div class="card form-card">
        @include('articles._form', [
            'action' => route('articles.store'),
            'method' => 'POST',
            'button' => 'Create Article',
        ])
    </div>
@endsection