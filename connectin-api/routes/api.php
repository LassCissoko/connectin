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
 
// Ressource pour afficher les utilisateurs & postes
Route::apiResource('users', UserController::class);
Route::apiResource('posts', PostController::class);
 
// Route pour la gestions des likes
Route::post('/post/{post}/like', [PostLikeController::class, 'toggle'])->name('posts.likes')->middleware('auth:sanctum');
Route::post('/comment/{comment}/like', [CommentLikeController::class, 'toggle'])->name('comment.like')->middleware('auth:sanctum');
 
// Routes pour la création, modification & suppression des commentaires
Route::post('/comment/{comment}',[CommentController::class, 'store'])->name('comment.store')->middleware('auth:sanctum');
Route::put('/comment/{comment}',[CommentController::class, "update"])->name('comment.update')->middleware('auth:sanctum');
Route::delete('/comment/{comment}', [CommentController::class, 'delete'])->name('comment.delete')->middleware('auth:sanctum');
 
 
Route::put('/users/{user}/password', [UserController::class, 'updatePassword'])->name('user.password.update')->middleware('auth:sanctum');
 
Route::get("/ping", function () {
    return response()->json(["status" => "ok", "message" => "API fonctionnelle"]);
});
 

Route::post('/register', [AuthController::class, 'register'])->name('registration');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth:sanctum');