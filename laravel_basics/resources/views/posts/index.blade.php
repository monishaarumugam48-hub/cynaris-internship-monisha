@extends('layouts.site')

@section('title', 'My Applications')
@section('heading', $title)

@section('content')
    @forelse ($applications as $application)
        <div class="card">
            <h3><a href="{{ route('jobs.show', $application->jobListing) }}">{{ $application->jobListing->title }}</a></h3>
            <p class="meta">
                {{ $application->jobListing->company }} · Applied {{ $application->created_at->format('d M Y') }} ·
                <span class="badge badge-{{ $application->status }}">{{ ucfirst($application->status) }}</span>
            </p>
        </div>
    @empty
        <p>You haven't applied to any jobs yet. <a href="{{ route('jobs.index') }}">Browse jobs</a>.</p>
    @endforelse
@endsection