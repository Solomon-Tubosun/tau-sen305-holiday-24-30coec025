<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\MyPostController;

Route::get('/', [BlogController::class, 'index'])->name('home');
Route::get('/posts/{post}', [BlogController::class, 'show'])->name('posts.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);

    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/my-posts', [MyPostController::class, 'index'])->name('my-posts.index');
    Route::get('/my-posts/create', [MyPostController::class, 'create'])->name('my-posts.create');
    Route::post('/my-posts', [MyPostController::class, 'store'])->name('my-posts.store');

    Route::get('/my-posts/{post}/edit', [MyPostController::class, 'edit'])->name('my-posts.edit');
    Route::put('/my-posts/{post}', [MyPostController::class, 'update'])->name('my-posts.update');
    Route::delete('/my-posts/{post}', [MyPostController::class, 'destroy'])->name('my-posts.destroy');

    Route::post('/posts/{post}/comments', [MyPostController::class, 'comment'])->name('comments.store');
    Route::delete('/comments/{comment}', [MyPostController::class, 'deleteComment'])->name('comments.destroy');
});