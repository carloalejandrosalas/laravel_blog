<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::middleware(['visitor.handling'])->group(function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
});
