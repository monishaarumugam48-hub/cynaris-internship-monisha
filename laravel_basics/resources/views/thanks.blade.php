@extends('layouts.site')

@section('title', 'Thank You')
@section('heading', $title)

@section('content')
    <div class="alert alert-success" role="status">
        Thanks, {{ $contact['name'] }}! Your message was validated.
    </div>

    <div class="card">
        <ul class="plain-list">
            <li><strong>Email:</strong> {{ $contact['email'] }}</li>
            <li><strong>Subject:</strong> {{ $contact['subject'] }}</li>
            <li><strong>Message:</strong> {{ $contact['message'] }}</li>
        </ul>
    </div>

    <p><a class="btn" href="{{ route('home') }}">Back to Home</a></p>
@endsection