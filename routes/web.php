<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::middleware(['visitor.handling'])->group(function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.show');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/email/verify', [AuthController::class, 'verifyEmail'])->name('email.verify');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
