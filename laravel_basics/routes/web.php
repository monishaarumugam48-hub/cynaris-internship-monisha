<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DbDemoController;
use App\Http\Controllers\DebugController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/* ---------- Public pages ---------- */
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/courses', [PageController::class, 'courses'])->name('courses');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/contact/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');

Route::resource('articles', ArticleController::class);
Route::get('/db-demo', [DbDemoController::class, 'index'])->name('db.demo');
Route::view('/api-demo', 'api-demo')->name('api.demo');

/* ---------- Protected pages (auth middleware) ---------- */
Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Blog management
    Route::resource('posts', PostController::class)->except(['index', 'show']);

    // CAPSTONE: post and manage jobs, apply
    // Registered BEFORE the public routes so /jobs/create is not read as /jobs/{job}
    Route::resource('jobs', JobListingController::class)->except(['index', 'show']);
    Route::get('/my-jobs', [JobListingController::class, 'mine'])->name('jobs.mine');
    Route::post('/jobs/{job}/apply', [JobApplicationController::class, 'store'])->name('applications.store');
    Route::get('/my-applications', [JobApplicationController::class, 'index'])->name('applications.index');
});

// Anyone can read
Route::resource('posts', PostController::class)->only(['index', 'show']);
Route::resource('jobs', JobListingController::class)->only(['index', 'show']);

// Debug-only page (never registered in production)
if (! app()->isProduction()) {
    Route::get('/debug/report', [DebugController::class, 'report'])->name('debug.report');
}

require __DIR__ . '/auth.php';