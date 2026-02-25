<?php

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Symfony\Component\HttpFoundation\Request;

Route::get('/user', function (Request $request) {
    
})->middleware('auth:sanctum');

Route::apiResource('user', UserController::class);


Route::get("/ping", function () {
    return response()->json(["status" => "ok", "message" => "API fonctionnelle"]);
});
