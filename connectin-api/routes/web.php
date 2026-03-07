<?php
 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;
 
 
Route::get('/', function () {
    return view('/auth.register');
});
 
Route::get('/register', [AuthController::class, 'showSignUp'])->name('register');
Route::post('/register', [AuthController::class, 'signUp'])->name('registration.register');
 
Route::get('/login', [AuthController::class, 'showFormLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
 
Route::get('/welcome', [AuthController::class, 'showFormWelcome'])->name('welcome');
Route::post('/welcome', [AuthController::class, 'welcome'])->name('welcome.submit');
 
Route::get('/accueil', [AuthController::class, 'showFormAccueil'])->name('accueil');
Route::post('/accueil', [AuthController::class, 'accueil'])->name('accueil.submit');
 
Route::get('/profil', [AuthController::class, 'showFormAccueil'])->name('accueil');
Route::post('/profil', [AuthController::class, 'accueil'])->name('accueil.submit');
 
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
 
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
 
Route::get('/welcome', function () {
    return view('auth.welcome');
})->name('welcome');
 
Route::get('/accueil', function () {
    return view('auth.accueil');
})->name('accueil');
 
Route::get('/profil', function () {
    return view('auth.profil');
})->name('profil'); 