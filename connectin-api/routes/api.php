<?php
 
// use Illuminate\Http\Request;
namespace App\Http\Controllers;
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\PostLikeController;
use App\Http\Controllers\UserController;
// use Symfony\Component\HttpFoundation\Request;
use App\Models\Comment;
use Illuminate\Auth\Events\Logout;
use Symfony\Component\HttpKernel\HttpCache\Store;
use Illuminate\Http\Request;
 
Route::get('/user', function (Request $request) {
 return $request->user();
})->middleware('auth:sanctum');

// Route modification de mot de passe
Route::put('/users/password', [UserController::class, 'updatePassword'])->name('password.update')->middleware('auth:sanctum');


// Ressource pour afficher les utilisateurs & postes
Route::apiResource('users', UserController::class);
Route::apiResource('posts', PostController::class);

// Route pour la création, modification & supression des postes
Route::get('/posts', [PostController::class, "index"])->name('post.index')->middleware('auth:sanctum');
Route::post('/posts',[PostController::class, 'store'])->name('post.store')->middleware('auth:sanctum');
Route::put('/posts',[PostController::class, 'update'])->name('post.update')->middleware('auth:sanctum');
Route::delete('/posts/{post}',[PostController::class, 'destroy'])->name('post.destroy')->middleware('auth:sanctum');

// Routes pour la création, modification & suppression des commentaires
Route::post('/comments/{post}/comments',[CommentController::class, 'store'])->name('comment.store')->middleware('auth:sanctum');
Route::put('/comments',[CommentController::class, "update"])->name('comment.update')->middleware('auth:sanctum');
Route::get('/comments', [CommentController::class, 'index'])->name('comment.index')->middleware('auth:sanctum');
Route::delete('/comments/{', [CommentController::class, 'destroy'])->name('comment.delete')->middleware('auth:sanctum');

 
// Route pour la gestions des likes
Route::post('/posts/{post}/like', [PostLikeController::class, 'toggle'])->name('posts.likes')->middleware('auth:sanctum');
Route::post('/comments/{comment}/like', [CommentLikeController::class, 'toggle'])->name('comment.like')->middleware('auth:sanctum');
 
// Route pour l'authentification
Route::post('/register', [AuthController::class, 'register'])->name('registration');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth:sanctum');

// Route pour la supression des compte
Route::delete('/user/delete', [UserController::class, 'destroy'])->name('user.delete')->middleware('auth:sanctum');

// Test API
Route::get("/ping", function () {
    return response()->json(["status" => "ok", "message" => "API fonctionnelle"]);
});