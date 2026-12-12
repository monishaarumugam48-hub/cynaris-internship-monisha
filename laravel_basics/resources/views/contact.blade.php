@extends('layouts.site')

@section('title', 'Contact')
@section('heading', $title)

@section('content')
    <div class="card form-card">

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                Please fix {{ $errors->count() }} problem(s) below.
            </div>
        @endif

        <form method="POST" action="{{ route('contact.submit') }}" novalidate>
            @csrf

            <label for="name">Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="50">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror

            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="100">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror

            <label for="subject">Subject *</label>
            <select id="subject" name="subject">
                <option value="">-- Choose --</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                @endforeach
            </select>
            @error('subject') <p class="field-error">{{ $message }}</p> @enderror

            <label for="message">Message * (10 to 500 characters)</label>
            <textarea id="message" name="message" rows="5" maxlength="500">{{ old('message') }}</textarea>
            @error('message') <p class="field-error">{{ $message }}</p> @enderror

            <button type="submit" class="btn">Send (POST)</button>
        </form>
    </div>
@endsection