<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

// Handle routes for visitors.
Route::middleware(['visitor.handling'])->group(function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
});

// Public routes for guests only.
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.show');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Private routes for authenticated users.
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/settings', [AuthController::class, 'settings'])->name('settings');
    Route::post('/settings', [AuthController::class, 'updateSettings'])->name('settings.update');

    // Posts
    Route::post('/posts/{post:slug}/toggle-saved', [PostController::class, 'toggleSaved'])->name('posts.toggle-saved');
    Route::post('/posts/{post:slug}/toggle-like', [PostController::class, 'toggleLike'])->name('posts.toggle-like');
    Route::get('/bookmarks', [PostController::class, 'bookmarks'])->name('bookmarks');

    // TODO create a middleware for admin-only routes.
    Route::get('/subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
});

// Available for authenticated and guest users.
Route::get('/email/verify', [AuthController::class, 'verifyEmail'])->name('email.verify');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::post('/subscribers', [SubscriberController::class, 'store'])->name('subscribers.store');
