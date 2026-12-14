@extends('layouts.site')

@section('title', 'My Jobs')
@section('heading', $title)

@section('content')
    <p><a class="btn btn-small" href="{{ route('jobs.create') }}">+ Post a Job</a></p>

    @forelse ($jobs as $job)
        <div class="card">
            <h3><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></h3>
            <p class="meta">
                {{ $job->company }} · {{ $job->location }} ·
                <span class="badge badge-{{ $job->status }}">{{ ucfirst($job->status) }}</span>
                · {{ $job->applications_count }} applicant(s)
            </p>
            <div class="actions">
                <a class="btn btn-small" href="{{ route('jobs.show', $job) }}">Applicants</a>
                <a class="btn btn-small btn-outline" href="{{ route('jobs.edit', $job) }}">Edit</a>
            </div>
        </div>
    @empty
        <p>You haven't posted any jobs yet.</p>
    @endforelse
@endsection