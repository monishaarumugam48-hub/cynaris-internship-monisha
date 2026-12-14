<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// All routes here automatically get the /api prefix.

// Login gives a token (max 5 attempts per minute)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.login');

// ENDPOINTS 1 and 2: public (read)
Route::get('/posts', [PostController::class, 'index'])->name('api.posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('api.posts.show');

// Protected: need "Authorization: Bearer <token>"
Route::middleware('auth:sanctum')->group(function () {
    // ENDPOINTS 3, 4 and 5: write
    Route::post('/posts', [PostController::class, 'store'])->name('api.posts.store');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('api.posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('api.posts.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/user', fn (Request $request) => $request->user())->name('api.user');

    Route::get('/user', [AuthController::class, 'me'])->name('api.user');
});