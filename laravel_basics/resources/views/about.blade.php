@extends('layouts.site')

@section('title', 'About')
@section('heading', $title)

@section('content')
    <div class="card">
        <ul class="plain-list">
            @foreach ($profile as $label => $value)
                <li><strong>{{ $label }}:</strong> {{ $value }}</li>
            @endforeach
        </ul>
    </div>
@endsection