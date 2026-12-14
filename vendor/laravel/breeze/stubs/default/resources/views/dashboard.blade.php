@extends('layouts.app')
@section('content')
<h1>Dashboard</h1>
@endsection

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-2">
                    <p class="text-lg font-semibold">Welcome, {{ Auth::user()->name }}!</p>
                    <p>Email: {{ Auth::user()->email }}</p>
                    <p>Phone: {{ Auth::user()->phone }}</p>
                    <p>Email verified: {{ Auth::user()->hasVerifiedEmail() ? 'Yes' : 'No' }}</p>

                    <p class="pt-4">
                        <a class="underline" href="{{ route('posts.create') }}">Write a blog post</a> ·
                        <a class="underline" href="{{ route('posts.index') }}">View blog</a> ·
                        <a class="underline" href="{{ route('home') }}">Home</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>