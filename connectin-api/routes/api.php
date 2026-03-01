<?php

// use Illuminate\Http\Request;
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\PostLikeController;
use App\Http\Controllers\UserController;
use Dom\Comment;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\HttpCache\Store;

Route::get('/user', function (Request $request) {

})->middleware('auth:sanctum');

Route::apiResource('user', UserController::class);
ROute::apiResource('post', PostController::class);

Route::apiResource('like', PostLikeController::class);
Route::apiResource('commentlike', CommentLikeController::class);


Route::get("/ping", function () {
    return response()->json(["status" => "ok", "message" => "API fonctionnelle"]);
});


// Routes pour la création et suppression des likes des posts
Route::post('/posts/{post}/like', [PostLikeController::class, 'store'])->name('posts.likes.store');
Route::delete('/likes/{like}', [PostLikeController::class, 'destroy'])->name('posts.likes.destroy');

// Routes pour la création, modification & suppression des commentaires
Route::post('/comment',[CommentController::class, 'store'])->name('comment.store');
Route::post('/comment',[CommentController::class, "update"])->name('comment.update');
Route::delete('/comment', [CommentController::class, 'delete'])->name('comment.delete');

// Routes pour la création et suppression des likes des commentaires
// Route::post('/comment/{post}/like', [CommentLikeController::class, 'store'])->name('comment.likes.store');
// Route::delete('/likes/{like}', [CommentLikeController::class, 'destroy'])->name('comment.likes.destroy');
Route::post('/comment/{comment}/like', [CommentLikeController::class, 'toggle'])->name('comment.like')->middleware('auth:sanctum');

