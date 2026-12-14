<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DbDemoController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebugController;

/* ---------- Public pages (Days 2 to 4) ---------- */
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/courses', [PageController::class, 'courses'])->name('courses');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/contact/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');

Route::resource('articles', ArticleController::class);
Route::get('/db-demo', [DbDemoController::class, 'index'])->name('db.demo');

Route::view('/api-demo', 'api-demo')->name('api.demo');

/* ---------- PROTECTED ROUTE 1 and 2: /dashboard and /profile ---------- */
// 'verified' also requires the user to have verified their email
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Debug-only page: never registered in production
if (! app()->isProduction()) {
    Route::get('/debug/report', [DebugController::class, 'report'])->name('debug.report');
}

require __DIR__.'/auth.php';  

    /* ---------- PROTECTED ROUTE 3: blog management (/posts/create, edit, delete) ---------- */
    // Registered BEFORE the public posts routes so /posts/create is not read as /posts/{post}
    Route::resource('posts', PostController::class)->except(['index', 'show']);
});

// Anyone can read the blog
Route::resource('posts', PostController::class)->only(['index', 'show']);

/* ---------- Breeze: register, login, logout, password reset, email verification ---------- */
require __DIR__ . '/auth.php';

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');