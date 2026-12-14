@extends('layouts.site')

@section('title', 'Post a Job')
@section('heading', $title)

@section('content')
    <div class="card form-card">
        @include('jobs._form', ['action' => route('jobs.store'), 'method' => 'POST', 'button' => 'Post job'])
    </div>
@endsection
