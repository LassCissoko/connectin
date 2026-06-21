<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\PostLikeController;
use App\Http\Controllers\UserController;

Route::get('/ping', function () {
    return response()->json(['status' => 'ok', 'message' => 'API fonctionnelle']);
});

// Routes publiques
Route::post('/register', [AuthController::class, 'register'])->name('registration');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Routes protégées
Route::middleware('auth:sanctum')->group(function () {

    // Utilisateur connecté
    Route::get('/user', fn(Request $r) => $r->user());
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::put('/user', [UserController::class, 'updateProfile'])->name('user.update');
    Route::post('/user/avatar', [UserController::class, 'uploadAvatar'])->name('user.avatar');
    Route::put('/user/password', [UserController::class, 'updatePassword'])->name('password.update');
    Route::delete('/user', [UserController::class, 'destroy'])->name('user.delete');

    // Utilisateurs (consultation)
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('user.show');

    // Posts
    Route::get('/posts', [PostController::class, 'index'])->name('post.index');
    Route::post('/posts', [PostController::class, 'store'])->name('post.store');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('post.show');
    Route::post('/posts/{post}', [PostController::class, 'update'])->name('post.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('post.destroy');

    // Commentaires
    Route::get('/posts/{post}/comments', [CommentController::class, 'byPost'])->name('comment.by.post');
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comment.store');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comment.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comment.delete');

    // Likes
    Route::post('/posts/{post}/like', [PostLikeController::class, 'toggle'])->name('posts.likes');
    Route::post('/comments/{comment}/like', [CommentLikeController::class, 'toggle'])->name('comment.like');
});
