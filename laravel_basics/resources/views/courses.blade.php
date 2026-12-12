@extends('layouts.site')

@section('title', 'Courses')
@section('heading', $title)

@section('content')
    <p class="lead">Total learning time: <strong>{{ $totalWeeks }} weeks</strong></p>

    <div class="grid">
        @forelse ($courses as $course)
            <article class="card">
                <h3>{{ $course['name'] }}</h3>
                <p>Level: {{ $course['level'] }}</p>
                <p>Duration: {{ $course['weeks'] }} {{ Str::plural('week', $course['weeks']) }}</p>
            </article>
        @empty
            <p>No courses available.</p>
        @endforelse
    </div>
@endsection