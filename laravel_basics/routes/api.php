<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobListingController as ApiJobListingController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;

// All routes here automatically get the /api prefix.

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.login');

// Public (read)
Route::get('/posts', [PostController::class, 'index'])->name('api.posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('api.posts.show');
Route::get('/jobs', [ApiJobListingController::class, 'index'])->name('api.jobs.index');
Route::get('/jobs/{job}', [ApiJobListingController::class, 'show'])->name('api.jobs.show');

// Protected: need "Authorization: Bearer <token>"
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/posts', [PostController::class, 'store'])->name('api.posts.store');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('api.posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('api.posts.destroy');

    Route::post('/jobs', [ApiJobListingController::class, 'store'])->name('api.jobs.store');
    Route::put('/jobs/{job}', [ApiJobListingController::class, 'update'])->name('api.jobs.update');
    Route::delete('/jobs/{job}', [ApiJobListingController::class, 'destroy'])->name('api.jobs.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/user', [AuthController::class, 'me'])->name('api.user');
});