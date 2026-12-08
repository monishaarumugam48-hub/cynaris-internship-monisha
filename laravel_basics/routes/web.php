<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DbDemoController;
use App\Http\Controllers\PostController;

// 1. GET  /                  home
Route::get('/', [PageController::class, 'home'])->name('home');

// 2. GET  /about             about
Route::get('/about', [PageController::class, 'about'])->name('about');

// 3. GET  /courses           courses
Route::get('/courses', [PageController::class, 'courses'])->name('courses');

// 4. GET  /contact           contact form
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');

// 5. POST /contact           form submit
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Extra (success page after the POST)
Route::get('/contact/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');

// One line creates all 7 CRUD routes (index, create, store, show, edit, update, destroy)
Route::resource('articles', ArticleController::class);

Route::get('/db-demo', [DbDemoController::class, 'index'])->name('db.demo');

Route::resource('posts', PostController::class);