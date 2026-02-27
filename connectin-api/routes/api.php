<?php

// use Illuminate\Http\Request;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\PostLikeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Symfony\Component\HttpFoundation\Request;

Route::get('/user', function (Request $request) {
    
})->middleware('auth:sanctum');

Route::apiResource('user', UserController::class);
ROute::apiResource('post', PostController::class);

Route::apiResource('like', PostLikeController::class);
Route::apiResource('commentlike', CommentLikeController::class);


Route::get("/ping", function () {
    return response()->json(["status" => "ok", "message" => "API fonctionnelle"]);
});


// routes pour la création et suppression des likes des posts

Route::post('/posts/{post}/like', [PostLikeController::class, 'store'])->name('posts.likes.store');
Route::delete('/likes/{like}', [PostLikeController::class, 'destroy'])->name('posts.likes.destroy');

// routes pour la création et suppression des likes des commentaires

Route::post('/comment/{post}/like', [CommentLikeController::class, 'store'])->name('comment.likes.store');
Route::delete('/likes/{like}', [CommentLikeController::class, 'destroy'])->name('comment.likes.destroy');


