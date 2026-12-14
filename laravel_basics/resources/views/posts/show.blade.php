@extends('layouts.site')

@section('title', $job->title)
@section('heading', $title)

@section('content')
    <div class="card">
        <p class="meta">{{ $job->company }} · {{ $job->location }}</p>
        <p class="meta">
            <span class="badge badge-type">{{ ucfirst($job->type) }}</span>
            <span class="badge badge-{{ $job->status }}">{{ ucfirst($job->status) }}</span>
            @if ($job->salary_range) · {{ $job->salary_range }} @endif
            · Posted by {{ $job->user->name }}, {{ $job->created_at->diffForHumans() }}
        </p>

        <p class="article-body">{{ $job->description }}</p>

        <div class="actions">
            @if ($isOwner)
                <a class="btn btn-small" href="{{ route('jobs.edit', $job) }}">Edit</a>
                <form method="POST" action="{{ route('jobs.destroy', $job) }}"
                      onsubmit="return confirm('Delete this job and its applications?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-small btn-danger">Delete</button>
                </form>
            @endif
            <a class="btn btn-small btn-outline" href="{{ route('jobs.index') }}">All jobs</a>
        </div>
    </div>

    @if ($isOwner)
        <h2>Applicants ({{ $applicants->count() }})</h2>
        @forelse ($applicants as $application)
            <div class="card applicant">
                <p><strong>{{ $application->user->name }}</strong> · {{ $application->user->email }}</p>
                <p class="meta">
                    Applied {{ $application->created_at->diffForHumans() }} ·
                    <span class="badge badge-{{ $application->status }}">{{ ucfirst($application->status) }}</span>
                </p>
                <p>{{ $application->cover_letter }}</p>
            </div>
        @empty
            <p>No applications yet.</p>
        @endforelse

    @elseif ($job->status !== 'open')
        <div class="alert alert-error" role="status">This job is closed.</div>

    @elseif (! auth()->check())
        <p><a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">register</a> to apply.</p>

    @elseif ($hasApplied)
        <div class="alert alert-success" role="status">You have already applied to this job.</div>

    @else
        <div class="card form-card">
            <h2>Apply for this job</h2>
            <form method="POST" action="{{ route('applications.store', $job) }}" novalidate>
                @csrf
                <label for="cover_letter">Cover letter * (20 to 2000 characters)</label>
                <textarea id="cover_letter" name="cover_letter" rows="6" maxlength="2000">{{ old('cover_letter') }}</textarea>
                @error('cover_letter') <p class="field-error">{{ $message }}</p> @enderror
                <button type="submit" class="btn">Submit application</button>
            </form>
        </div>
    @endif
@endsection