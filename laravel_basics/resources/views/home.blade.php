@extends('layouts.site')

@section('title', 'Home')
@section('heading', $title)

@section('content')
    <p class="lead">
        Hello, <strong>{{ $intern }}</strong>! This project is part of the
        internship at {{ $company }}.
    </p>

    <h2>Topics covered today</h2>
    <div class="grid">
        @foreach ($topics as $topic)
            <article class="card">
                <h3>{{ $loop->iteration }}. {{ $topic }}</h3>
            </article>
        @endforeach
    </div>

    <p>
        <a class="btn" href="{{ route('courses') }}">View courses</a>
        <a class="btn btn-outline" href="{{ route('contact.show') }}">Contact</a>
    </p>
@endsection